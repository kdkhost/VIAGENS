<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\ResourceController;
use App\Http\Controllers\PublicCalendarController;
use App\Http\Controllers\PublicFormController;
use App\Http\Controllers\PublicQuoteController;
use App\Http\Controllers\WebhookController;
use Illuminate\Support\Facades\Route;

Route::post('webhooks/mercadopago', [WebhookController::class, 'mercadopago'])
    ->middleware('throttle:120,1')
    ->name('webhooks.mercadopago');
Route::post('webhooks/evolution', [WebhookController::class, 'evolution'])
    ->middleware('throttle:120,1')
    ->name('webhooks.evolution');
Route::post('webhooks/{gateway}', [WebhookController::class, 'dynamic'])
    ->middleware('throttle:120,1')
    ->name('webhooks.dynamic');

Route::prefix('v1')->group(function () {
    Route::post('auth/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
    Route::post('public/orcamentos', [PublicQuoteController::class, 'store'])->middleware('throttle:20,1');
    Route::post('public/formularios/{type}', [PublicFormController::class, 'store'])->middleware('throttle:30,1');
    Route::get('public/calendario', [PublicCalendarController::class, 'index'])->middleware('throttle:60,1');
    Route::get('public/cms', [\App\Http\Controllers\Api\V1\CmsPublicController::class, 'index']);
    Route::get('public/cms/pages/{slug}', [\App\Http\Controllers\Api\V1\CmsPublicController::class, 'getPage']);

    Route::middleware(['jwt', 'throttle:120,1'])->group(function () {
        Route::get('me', [AuthController::class, 'me']);
        Route::get('modules', [ResourceController::class, 'modules']);
        Route::get('{module}', [ResourceController::class, 'index']);
        Route::post('{module}', [ResourceController::class, 'store']);
        Route::get('{module}/{record}', [ResourceController::class, 'show']);
        Route::put('{module}/{record}', [ResourceController::class, 'update']);
        Route::delete('{module}/{record}', [ResourceController::class, 'destroy']);
    });
});
