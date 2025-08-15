<?php

use App\Http\Controllers\ViewController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::controller(ViewController::class)->prefix('dataset')->group(function(){
    Route::get('/home','index')->name('home');
    Route::get('/show','show')->name('show');
    Route::get('/create','create')->name('create');
    Route::post('/store','store')->name('store');
    Route::get('/edit/{id}','edit/{id}')->name('edit');
    Route::post('/update/{id}','update/{id}')->name('update');
    Route::delete('/destroy/{id}','destroy')->name('destroy');
});