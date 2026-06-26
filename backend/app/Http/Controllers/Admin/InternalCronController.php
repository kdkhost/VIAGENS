<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InternalCronTask;
use App\Services\ApiResponder;
use App\Services\InternalCronRunner;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class InternalCronController extends Controller
{
    public function index()
    {
        return view('admin.crons.index', [
            'tasks' => InternalCronTask::query()->with(['runs' => fn ($query) => $query->latest()->limit(1)])->orderBy('name')->get(),
            'runs' => \App\Models\InternalCronRun::query()->latest()->limit(80)->get(),
        ]);
    }

    public function create()
    {
        return view('admin.crons.form', [
            'task' => new InternalCronTask(['frequency_minutes' => 5, 'timeout_seconds' => 120, 'without_overlap' => true, 'is_active' => true]),
            'action' => route('admin.crons.store'),
            'method' => 'post',
        ]);
    }

    public function store(Request $request)
    {
        $task = InternalCronTask::query()->create($this->validated($request));

        return ApiResponder::success('Tarefa interna cadastrada com sucesso.', [
            'task' => $task,
            'redirect' => route('admin.crons.index', [], false),
        ], 201);
    }

    public function edit(InternalCronTask $task)
    {
        return view('admin.crons.form', [
            'task' => $task,
            'action' => route('admin.crons.update', $task),
            'method' => 'put',
        ]);
    }

    public function update(Request $request, InternalCronTask $task)
    {
        $task->update($this->validated($request, $task));

        return ApiResponder::success('Tarefa interna atualizada com sucesso.', [
            'task' => $task->fresh(),
            'redirect' => route('admin.crons.index', [], false),
        ]);
    }

    public function run(InternalCronTask $task, InternalCronRunner $runner)
    {
        $run = $runner->runTask($task, true);

        return ApiResponder::success('Tarefa executada.', [
            'run' => $run,
            'redirect' => route('admin.crons.index', [], false),
        ]);
    }

    /** @return array<string, mixed> */
    private function validated(Request $request, ?InternalCronTask $task = null): array
    {
        $uniqueSlug = Rule::unique('internal_cron_tasks', 'slug');
        if ($task?->exists) {
            $uniqueSlug->ignore($task->id);
        }

        $data = $request->validate([
            'slug' => ['required', 'string', 'max:120', $uniqueSlug],
            'name' => ['required', 'string', 'max:180'],
            'description' => ['nullable', 'string', 'max:1000'],
            'command' => ['required', 'string', 'max:180', 'not_regex:/migrate:fresh|migrate:refresh|migrate:reset|db:wipe/i'],
            'frequency_minutes' => ['required', 'integer', 'min:1', 'max:10080'],
            'timeout_seconds' => ['required', 'integer', 'min:10', 'max:3600'],
            'without_overlap' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
            'parameters_json' => ['nullable', 'json'],
        ]);

        $data['parameters'] = filled($data['parameters_json'] ?? null)
            ? json_decode((string) $data['parameters_json'], true)
            : [];
        unset($data['parameters_json']);

        return $data + [
            'without_overlap' => false,
            'is_active' => false,
            'next_run_at' => now(),
        ];
    }
}
