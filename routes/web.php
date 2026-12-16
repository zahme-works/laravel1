<?php

use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::view("/", "welcome");
Route::get("/home", [PageController::class, 'home']);
Route::get('/', function () {
    return view('welcome');
});

// Route::get('/contact', function () {
//     return "quizada@clsu2.edu.ph";
// });

// Route::get('/about', function () {
//     return "BSIT student at Central Luzon State University";
// });

//Route::get('/hello', [PageController::class,'index']);
Route::get('/home', [PageController::class,'home'])->name('home');
Route::get('/about', [PageController::class,'about'])->name('about');
Route::get('/contact', [PageController::class,'contact'])->name('contact');

