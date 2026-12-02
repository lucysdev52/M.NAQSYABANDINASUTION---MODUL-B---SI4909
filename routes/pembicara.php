<?php

use App\Http\Controllers\PembicaraController;
use Illuminate\Support\Facades\Route;

// membuat 7 route CRUD pembicara sekaligus, hanya bisa dibuka setelah login
Route::resource('pembicara', PembicaraController::class)
    ->parameters(['pembicara' => 'pembicara'])
    ->middleware('auth');
