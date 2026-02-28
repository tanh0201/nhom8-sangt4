<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Models\User;

// Trang chủ bán điện thoại
Route::get('/', [ProductController::class, 'index'])->name('home');

// Trang Demo CRUD User cho thầy xem
Route::get('/admin/users', function () {
    return view('user-table', ['users' => User::all()]);
})->name('admin.users');
