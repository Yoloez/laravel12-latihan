<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CobaController;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/about', function (){
    return view('about', [
        "nama" => "hanan fijananto",
        "usia" => 20
    ]);
});

Route::get('/home', function(){
    return view('welcome');
});

Route::get('contact', [CobaController::class, 'contact']);

