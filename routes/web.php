<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ChatController;

Route::get('/', [ChatController::class, 'index'])->name('chat.index');
Route::post('/chat', [ChatController::class, 'send'])->name('chat.send');
Route::post('/escalate', [ChatController::class, 'escalate'])->name('chat.escalate');
Route::post('/pruebas/chat', [ChatController::class, 'send'])->name('pruebas.chat');

