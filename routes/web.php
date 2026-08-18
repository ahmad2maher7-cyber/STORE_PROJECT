<?php

use App\Http\Controllers\CityController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::view('index','cms.index');
Route::view('templete','cms.templete');



Route::resource('cities', CityController::class);