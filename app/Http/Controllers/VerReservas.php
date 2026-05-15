<?php
namespace App\Http\Controllers;

use App\Models\Reservas;
use Illuminate\Http\Request;

class VerReservas extends Controller
{
    /**
     * Muestra todas las reservas con sus clientes
     */
    public function index()
    {
        $reservas = Reservas::with('cliente')
            ->orderBy('fecha_ingreso', 'desc')
            ->get();
        
        return view('ver_reservas', compact('reservas'));
    }
}
