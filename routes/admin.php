<?php

use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

Route::middleware(['auth', 'can:admin'])->prefix('admin')->name('admin.')->group(function(){
     Volt::route('register-user', 'pages.auth.register')->name('register');
     Volt::route('dashboard', 'pages.admin.dashboard')->name('dashboard');

});

