<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\User\HomeController;
use App\Http\Controllers\User\PostController;
use App\Http\Controllers\User\CareerController;
use App\Http\Controllers\User\ApplicationController;
use App\Http\Controllers\User\ContactUsController;

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\CareerController as AdminCareers;

Route::get('/', [HomeController::class, 'index']);

Route::get('/whats-up', [PostController::class, 'index']);

Route::get('/careers', [CareerController::class, 'index'])->name('user_careers');
Route::post('/careers/submit-application', [ApplicationController::class, 'submitApplication'])->name('submit_application');

Route::get('/contact-us', [ContactUsController::class, 'index']);

Route::post('/contact-us/send-message', [ContactUsController::class, 'sendMessage'])->name('send_message');

Route::prefix('admin')->group(function() {
    Route::get('/login', [AdminController::class, 'login'])->name('login');
    Route::post('/loginUser', [AdminController::class, 'loginUser'])->name('login_user');
});

Route::middleware('auth')->prefix('admin')->group(function() {
    Route::get('/', [AdminController::class, 'index'])->name('admin_dashboard');

    Route::get('/careers', [AdminCareers::class, 'index'])->name('admin_careers');
    Route::get('/careers/add_position', [AdminCareers::class, 'addPosition'])->name('add_position');
    Route::post('/careers/add_position/store_position', [AdminCareers::class, 'storePosition'])->name('store_position');
    Route::get('/careers/edit_position/{id}', [AdminCareers::class, 'editPosition'])->name('edit_position');
    Route::put('/careers/edit_position/{id}', [AdminCareers::class, 'updatePosition'])->name('update_position');
    Route::delete('/careers/delete_position/{id}', [AdminCareers::class, 'deletePosition'])->name('delete_position');

    Route::get('/posts', [AdminController::class, 'posts'])->name('admin_posts');

    Route::get('/messages', [AdminController::class, 'messages'])->name('admin_messages');

    Route::get('/logout', [AdminController::class, 'logout'])->name('logout');
});