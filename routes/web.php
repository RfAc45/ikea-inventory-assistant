<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;
use App\Http\Controllers\ChatController;

Route::get('/', [ChatController::class, 'index'])->name('chat.index');
Route::post('/chat', [ChatController::class, 'send'])->name('chat.send');
Route::post('/escalate', [ChatController::class, 'escalate'])->name('chat.escalate');
Route::post('/pruebas/chat', [ChatController::class, 'send'])->name('pruebas.chat');

Route::get('/run-migrations-temporal', function () {
    if (request('key') !== 'cambia-esto-por-algo-secreto-123') {
        abort(403);
    }
    Artisan::call('migrate', ['--force' => true]);
    return '<pre>' . Artisan::output() . '</pre>';
});