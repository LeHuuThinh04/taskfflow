<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MyTasksController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\FileController;
use App\Http\Controllers\TagController;
use Illuminate\Support\Facades\Route;

// 1. CHUYỂN HƯỚNG TRANG GỐC ĐẾN LOGIN
Route::get('/', function () {
    return redirect()->route('login'); // Redirect '/' to '/login'
});

// 2. NHÓM CÁC TRANG NỘI DUNG CHÍNH (BẮT BUỘC ĐĂNG NHẬP)
Route::middleware('auth')->group(function () {
    
    // Trang chính (Dashboard, My Tasks, Notes)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/my-tasks', [MyTasksController::class, 'index'])->name('my-tasks');
    Route::get('/notes', [NoteController::class, 'index'])->name('notes.index');

    // Xem chi tiết (Chỉ cho phép xem khi đã đăng nhập)
    Route::get('/projects/{id}', [ProjectController::class, 'show'])->name('projects.show');
    Route::get('/tasks/{id}', [TaskController::class, 'show'])->name('tasks.show');

    // Thao tác (CRUD)
    Route::post('/projects', [ProjectController::class, 'store'])->name('projects.store')->middleware('can:create-project');
    Route::put('/projects/{id}', [ProjectController::class, 'update'])->name('projects.update');
    Route::delete('/projects/{id}', [ProjectController::class, 'destroy'])->name('projects.destroy');
    Route::post('/projects/{id}/add-member', [ProjectController::class, 'addMember'])->name('projects.add-member');
    
    // Tasks
    Route::post('/tasks', [TaskController::class, 'store'])->name('tasks.store');
    Route::put('/tasks/{id}', [TaskController::class, 'update'])->name('tasks.update');
    Route::delete('/tasks/{id}', [TaskController::class, 'destroy'])->name('tasks.destroy');
    
    // Messages, Notes, Files, Tags, Profile (Giữ nguyên)
    Route::post('/messages', [MessageController::class, 'store'])->name('messages.store');
    
    Route::post('/notes', [NoteController::class, 'store'])->name('notes.store');
    Route::put('/notes/{id}', [NoteController::class, 'update'])->name('notes.update');
    Route::delete('/notes/{id}', [NoteController::class, 'destroy'])->name('notes.destroy');
    
    Route::post('/files', [FileController::class, 'store'])->name('files.store');
    Route::delete('/files/{id}', [FileController::class, 'destroy'])->name('files.destroy');
    Route::get('/files/{id}/download', [FileController::class, 'download'])->name('files.download');
    
    Route::post('/tags', [TagController::class, 'store'])->name('tags.store');
    Route::delete('/tags/{id}', [TagController::class, 'destroy'])->name('tags.destroy');
    
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Notifications
    Route::get('/notifications/{id}/read', [App\Http\Controllers\NotificationController::class, 'markAsReadAndRedirect'])
        ->name('notifications.read');
        
    Route::post('/notifications/mark-all-read', [App\Http\Controllers\NotificationController::class, 'markAllAsRead'])
        ->name('notifications.markAllRead');
});

require __DIR__.'/auth.php';