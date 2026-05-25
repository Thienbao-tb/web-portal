<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Customer\ProductController;









Route::get('/', function (Request $request) {
    return view('public.home');
})->name('home');



Route::get('/about', function (Request $request) {
    return view('public.about');
})->name('about');

Route::get('/contact', function (Request $request) {
    return view('public.contact');
})->name('contact');


Route::prefix('products')->name('public.products.')->group(function () {
    Route::get('/', [ProductController::class, 'publicIndex'])
        ->name('index');
    Route::get('/{id}', [ProductController::class, 'publicShow'])
        ->name('show');
});
