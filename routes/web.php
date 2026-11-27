<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    session()->put('draft', session('draft', 'Draft #'.random_int(1000, 9999)));

    return view('demo', ['partialsEnabled' => (bool) config('powergrid-partials.enabled')]);
})->name('demo');

Route::get('/reset', function () {
    session()->forget('draft');

    return redirect()->route('demo');
})->name('reset');
