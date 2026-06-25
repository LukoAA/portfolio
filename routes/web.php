<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProjectController;
use Illuminate\Http\Request;

Route::get('/', function () {
    return view('home');
});

Route::get('/about', function () {
    return view('about');
});

Route::get('/projects', [ProjectController::class, 'index']);

Route::get('/contact', function () {
    return view('contact');
});

Route::post('/contact', function (Request $request) {
    $name = $request->input('name');
    $email = $request->input('email');
    $message = $request->input('message');

    // For now, we just confirm receipt. Later this could email or save to a database.
    return back()->with('success', 'Thanks, ' . $name . '! Your message has been received.');
});