<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

Route::middleware(['auth', 'can:admin'])->prefix('admin')->name('admin.')->group(function(){
     Volt::route('register-user', 'pages.auth.register')->name('register');
     Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
     Route::get('products', [ProductController::class, 'index'])->name('products');
     Route::get('categories', [CategoryController::class, 'index'])->name('categories');
});

