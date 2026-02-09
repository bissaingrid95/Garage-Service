<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
 Route::get('/techniciens/technicien', function(){
    return view('techniciens.technicien');
 })->name('create.tech');