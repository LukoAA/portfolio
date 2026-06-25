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
    $validated = $request->validate([
        'name' => 'required|min:2',
        'email' => 'required|email',
        'message' => 'required|min:10',
    ]);

    $name = $validated['name'];

    // For now, we just confirm receipt. Later this could email or save to a database.
    return back()->with('success', 'Thanks, ' . $name . '! Your message has been received.');
});