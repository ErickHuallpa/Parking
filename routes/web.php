<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdministradorController;
use App\Http\Controllers\MapController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ConductorController;
use App\Http\Controllers\PersonalController;

use App\Http\Controllers\AuthController;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/',[HomeController::class,'index'])->name('home');
Route::get('/map', [MapController::class, 'index']);

Route::middleware(['auth:web,conductores,personales'])->group(function () {
    Route::get('/administradores', [AdministradorController::class, 'index'])->name('administradores.index');

    Route::get('/conductores', [ConductorController::class, 'index'])->name('conductores.index');

    Route::get('/personales', [PersonalController::class, 'index'])->name('personales.index');
});

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');