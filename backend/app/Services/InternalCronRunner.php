<?php

namespace App\Services;

use App\Models\InternalCronRun;
use App\Models\InternalCronTask;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;

class InternalCronRunner
{
    /** @return array<int, InternalCronRun> */
    public function runDue(int $limit = 10): array
    {
        $tasks = InternalCronTask::query()
            ->where('is_active', true)
            ->where(function ($query) {
                $query->whereNull('next_run_at')->orWhere('next_run_at', '<=', now());
            })
            ->orderBy('next_run_at')
            ->limit($limit)
            ->get();

        return $tasks->map(fn (InternalCronTask $task) => $this->runTask($task))->all();
    }

    public function runTask(InternalCronTask $task, bool $manual = false): InternalCronRun
    {
        $callback = fn () => $this->execute($task, $manual);

        if (! $task->without_overlap) {
            return $callback();
        }

        try {
            $lock = Cache::lock('internal-cron:'.$task->slug, max(30, $task->timeout_seconds));
        } catch (\Throwable) {
            return $callback();
        }

        if (! $lock->get()) {
            return InternalCronRun::query()->create([
                'internal_cron_task_id' => $task->id,
                'task_slug' => $task->slug,
                'status' => 'skipped',
                'started_at' => now(),
                'finished_at' => now(),
                'output' => 'Tarefa ignorada por sobreposicao.',
                'context' => ['manual' => $manual],
            ]);
        }

        try {
            return $callback();
        } finally {
            optional($lock)->release();
        }
    }

    private function execute(InternalCronTask $task, bool $manual): InternalCronRun
    {
        $startedAt = now();
        $run = InternalCronRun::query()->create([
            'internal_cron_task_id' => $task->id,
            'task_slug' => $task->slug,
            'status' => 'running',
            'started_at' => $startedAt,
            'context' => ['manual' => $manual, 'command' => $task->command],
        ]);

        $task->update(['status' => 'running', 'last_run_at' => $startedAt]);

        try {
            $exitCode = Artisan::call($task->command, $task->parameters ?: []);
            $finishedAt = now();
            $status = $exitCode === 0 ? 'success' : 'failed';

            $run->update([
                'status' => $status,
                'finished_at' => $finishedAt,
                'duration_ms' => (int) $startedAt->diffInMilliseconds($finishedAt),
                'output' => Artisan::output(),
                'context' => array_merge($run->context ?: [], ['exit_code' => $exitCode]),
            ]);

            $task->update([
                'status' => $status,
                'last_success_at' => $status === 'success' ? $finishedAt : $task->last_success_at,
                'next_run_at' => $finishedAt->copy()->addMinutes($task->frequency_minutes),
            ]);
        } catch (\Throwable $exception) {
            $finishedAt = now();
            $run->update([
                'status' => 'failed',
                'finished_at' => $finishedAt,
                'duration_ms' => (int) $startedAt->diffInMilliseconds($finishedAt),
                'error' => $exception->getMessage(),
            ]);

            $task->update([
                'status' => 'failed',
                'next_run_at' => $finishedAt->copy()->addMinutes($task->frequency_minutes),
            ]);
        }

        return $run->fresh();
    }
}
