<?php

use App\Http\Controllers\EquipmentController;
use App\Http\Controllers\HelloController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/hello', [HelloController::class, 'index']);
Route::get('/hello/{name}', [HelloController::class, 'name']);

// Shortcode for testing without using controller
// Route::get('/hello/{name}', function (string $name) {
//     return view('hello', ['name' => $name]);
// });

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/about', [PageController::class, 'about']);
Route::get('/team', [PageController::class, 'team']);

Route::redirect('/', '/equipment');
Route::resource('equipment', EquipmentController::class)->except('show');
