<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CobaController;
use App\Http\Controllers\userController;

Route::get('/', function () {
    return view('welcome');
});


// Route::get('/about', function (){
//     return view('about', [
//         "nama" => "hanan fijananto",
//         "usia" => 20
//     ]);
// });

Route::get('/about', [userController::class, 'index']);

Route::get('/home', function(){
    return view('welcome');
});

Route::get('contact', [CobaController::class, 'contact']);

