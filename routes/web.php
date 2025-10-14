<?php

use App\Livewire\Admin;
use App\Livewire\Jadwal;
use App\Livewire\Login;
use Illuminate\Support\Facades\Route;

Route::get('/', Jadwal::class);

Route::get('/admin', Admin::class);

Route::get('/login', function () {
    return view('livewire.login');
});
