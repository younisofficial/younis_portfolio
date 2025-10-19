<?php

use App\Http\Controllers\ContactController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });
Route::get('/', function () {
    return view('index');
});
Route::get('/my-works', function () {
    return view('myworks');
})->name('myworks');
Route::get('/contact', function () {
    return view('contact');
});

 Route::post('/contact', [ContactController::class, 'sendMessage'])->name('contact.send');