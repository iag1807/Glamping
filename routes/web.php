<?php
use App\Http\Controllers\Cliente;
use App\Http\Controllers\Reserva;
use App\Http\Controllers\VerReservas;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Rutas para Clientes
Route::get('/cliente', [Cliente::class, 'index'])->name('Cliente');
Route::post('/cliente', [Cliente::class, 'store'])->name('cliente.store');

// Rutas para Reservas
Route::get('/reserva', [Reserva::class, 'index'])->name('Reserva');
Route::post('/reserva', [Reserva::class, 'store'])->name('reserva.store');

// Rutas para Ver Reservas
Route::get('/ver_reservas', [VerReservas::class, 'index'])->name('VerReservas');

