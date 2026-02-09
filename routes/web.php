<?php

use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', function () {
    $projects = [
        ['title' => 'E-commerce Engine', 'desc' => '...'],
        // add more
    ];
    return view('home', compact('projects'));
});