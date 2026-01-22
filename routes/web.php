<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PagesController;
use App\Http\Controllers\AccessCodeController;


Route::get('/access-code', [AccessCodeController::class, 'showForm'])
    ->name('access.code.form');

Route::post('/access-code', [AccessCodeController::class, 'verify'])
    ->name('access.code.verify')->middleware('throttle:5,1');


Route::get('/', function () {
    return view('welcome');
});

Route::get('/who-we-are', [PagesController::class, 'who_we_are'])->name('who-we-are');
Route::get('/who-we-are/culture', [PagesController::class, 'culture'])->name('culture');
Route::get('/who-we-are/our-brands', [PagesController::class, 'brands'])->name('brands');
Route::get('/who-we-are/leadership', action: [PagesController::class, 'leadership'])->name('leadership');
Route::get('/who-we-are/contact', action: [PagesController::class, 'contact'])->name('contact');

Route::get('/who-we-are/history', action: [PagesController::class, 'history'])->name('history');


Route::get('/what-we-do', [PagesController::class, 'what_we_do'])->name(('what-we-do'));
Route::get('/what-we-do/energy', [PagesController::class, 'energy'])->name(('energy'));
Route::get('/what-we-do/technology-and-innovation', [PagesController::class, 'technology_innovation'])->name(('technology-and-innovation'));

Route::get('/worldwide', action: [PagesController::class, 'worldwide'])->name('worldwide');
Route::get('/sustainability', action: [PagesController::class, 'sustainability'])->name('sustainability');
Route::get('/sustainability/climate', action: [PagesController::class, 'climate'])->name('climate');
Route::get('/sustainability/environment', action: [PagesController::class, 'environment'])->name('environment');
Route::get('/sustainability/social-investment', action: [PagesController::class, 'social_investment'])->name('social-investment');



