<?php

use Illuminate\Support\Facades\Route;
use Illuminate\support\Facades\Http;
use Inertia\Inertia;

// Route::get('/', function () {
//     return Inertia::render('welcome');
// })->name('home');

// Route::middleware(['auth', 'verified'])->group(function () {
//     Route::get('dashboard', function () {
//         return Inertia::render('dashboard');
//     })->name('dashboard');
// });

// require __DIR__.'/settings.php';
// require __DIR__.'/auth.php';
//....................................check........................

// Route::get('/hi',function(){
//     $response = Http::get('https://www.google.com/');
//     return $response->body();
// });

//.................................................... testing ..............

use App\Http\Controllers\UrlController;

Route::get('/', [UrlController::class, 'index'])->name('home');
Route::post('/analyze', [UrlController::class, 'analyze'])->name('analyze');

Route::get('/', function () {
    return view('test');
})->name('test');
