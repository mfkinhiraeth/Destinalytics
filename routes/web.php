<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TripPlannerController;

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('home');
});

/*
|--------------------------------------------------------------------------
| AUTHENTICATED ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | MAIN PAGES
    |--------------------------------------------------------------------------
    */

    Route::get('/home', function () {
        return view('home');
    });

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::get('/profile', function () {
        return view('profile');
    });

    /*
    |--------------------------------------------------------------------------
    | HOTEL PAGES
    |--------------------------------------------------------------------------
    */

    Route::get('/hotel', function () {
        return view('hotel');
    });

    Route::get('/ruma', function () {
        return view('ruma');
    });

    Route::get('/hilton', function () {
        return view('hilton');
    });

    Route::get('/element', function () {
        return view('element');
    });

    Route::get('/regis', function () {
        return view('regis');
    });

    Route::get('/quill', function () {
        return view('quill');
    });

    Route::get('/aloft', function () {
        return view('aloft');
    });

    Route::get('/hyatt', function () {
        return view('hyatt');
    });

    Route::get('/star', function () {
        return view('star');
    });

    /*
    |--------------------------------------------------------------------------
    | ATTRACTIONS PAGES
    |--------------------------------------------------------------------------
    */

    Route::get('/attractions', function () {
        return view('attractions');
    });

    Route::get('/aquaria', function () {
        return view('aquaria');
    });

    Route::get('/klcc', function () {
        return view('klcc');
    });

    Route::get('/batu', function () {
        return view('batu');
    });

    Route::get('/pasarseni', function () {
        return view('pasarseni');
    });

    Route::get('/birdpark', function () {
        return view('birdpark');
    });

    Route::get('/mosque', function () {
        return view('mosque');
    });

    Route::get('/tower', function () {
        return view('tower');
    });

    Route::get('/museum', function () {
        return view('museum');
    });

    /*
    |--------------------------------------------------------------------------
    | TRIP PLANNER
    |--------------------------------------------------------------------------
    */

    Route::get('/trip-planner', function () {
        return view('trip-planner');
    });

    Route::post(
        '/trip-save',
        [TripPlannerController::class, 'store']
    );

    

    Route::get(
    '/trip-view/{id}',
    [TripPlannerController::class, 'show']
);

});

/*
|--------------------------------------------------------------------------
| AUTH ROUTES
|--------------------------------------------------------------------------
*/

require __DIR__.'/auth.php';