<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdministradorController;
use App\Http\Controllers\MapController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ConductorController;
use App\Http\Controllers\PersonalController;
use App\Http\Controllers\EstacionamientoController;
use App\Http\Controllers\VehiculoController;
use App\Http\Controllers\ParkingController;
use App\Http\Controllers\AuthController;
use App\Livewire\ParkingReserva;
use App\Models\EstacionamientoModel;
use App\Http\Controllers\EstacionamientoReporteController;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/',[HomeController::class,'index'])->name('home');
Route::get('/map', [MapController::class, 'index']);
Route::get('/estacionamientos', [EstacionamientoController::class, 'index'])->name('estacionamientos.index');




Route::middleware(['auth:web,conductores,personales'])->group(function () {
    Route::get('/administradores', [AdministradorController::class, 'index'])->name('administradores.index');

    Route::get('/conductores', [ConductorController::class, 'index'])->name('conductores.index');

    Route::get('/personales', [PersonalController::class, 'index'])->name('personales.index');

    Route::get('/vehiculos', [VehiculoController::class, 'index'])->name('vehiculos.index');

    Route::get('/parkings', [ParkingController::class, 'index'])->name('parkings.index');

    Route::get('/estacionamientos/add', function () {
        return view('estacionamientos.add');
    })->name('estacionamientos.add');

    Route::get('/parking/list', function () {
        return view('parkings.list');
    })->name('parkings.list');
    
    
    Route::get('/parking/reserva', function () {
        return view('parkings.reser');
    })->name('parkings.reser');
   
});

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/reporte-estacionamientos-pdf/{id}', [EstacionamientoReporteController::class, 'generarPDF'])->name('reporte.estacionamientos.pdf');
