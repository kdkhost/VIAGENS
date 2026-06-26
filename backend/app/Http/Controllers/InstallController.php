<?php

namespace App\Http\Controllers;

use App\Services\ApiResponder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class InstallController extends Controller
{
    public function index()
    {
        return view('install.index', [
            'php' => PHP_VERSION,
            'database' => $this->databaseStatus(),
            'installed' => Schema::hasTable('users') && Schema::hasTable('erp_modules'),
        ]);
    }

    public function run(Request $request)
    {
        $request->validate([
            'confirm' => ['accepted'],
        ]);

        Artisan::call('migrate', ['--force' => true]);
        Artisan::call('db:seed', ['--force' => true]);
        Artisan::call('storage:link');
        Artisan::call('optimize:clear');

        return ApiResponder::success('Instalacao executada com sucesso.', [
            'output' => trim(Artisan::output()),
            'redirect' => route('login', [], false),
        ]);
    }

    private function databaseStatus(): string
    {
        try {
            DB::connection()->getPdo();

            return 'Conectado';
        } catch (\Throwable $exception) {
            return 'Falha: '.$exception->getMessage();
        }
    }
}
