<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Datalapangancontroller;

Route::get('/', function () {
    return view('welcome');
});

// Route CRUD
Route::resource('datalapangan', Datalapangancontroller::class);
