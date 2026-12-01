<?php

use App\Http\Controllers\PhotoProxyController;
use App\Http\Controllers\ImpactWarriorController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ImpactWarriorController::class, 'index'])->name('dashboard');
Route::post('/sync', [ImpactWarriorController::class, 'sync'])->name('sync');
Route::get('/settings', [ImpactWarriorController::class, 'settings'])->name('settings');
Route::post('/settings', [ImpactWarriorController::class, 'updateSettings'])->name('settings.update');
Route::get('/print-pdf', [ImpactWarriorController::class, 'printPdf'])->name('print.pdf');

// Photo Proxy Route (Google Drive Image Resolver)
Route::get('/drive-image/{id}', [PhotoProxyController::class, 'show'])->name('drive.image');

// Auto Sync & Webhook Endpoints
Route::get('/api/auto-sync', [ImpactWarriorController::class, 'sync'])->name('api.auto_sync');
Route::post('/api/webhook/google-form', [ImpactWarriorController::class, 'webhook'])->name('api.webhook');
