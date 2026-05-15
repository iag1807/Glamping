<?php
namespace App\Http\Controllers;

use App\Http\Requests\ReservaRequest;
use App\Models\Cliente as ClienteModel;
use App\Models\Reservas as ReservasModel;
use Illuminate\Http\Request;

class Reserva extends Controller
{
    /**
     * Muestra el formulario para crear una reserva
     */
    public function index()
    {
        $clientes = ClienteModel::where('estado', 'activo')->get();
        return view('reserva', compact('clientes'));
    }

    /**
     * Guarda una nueva reserva con validación
     */
    public function store(ReservaRequest $request)
    {
        try {
            $reserva = ReservasModel::create([
                'cliente_id' => $request->cliente_id,
                'fecha_ingreso' => $request->fecha_ingreso,
                'fecha_salida' => $request->fecha_salida,
                'tipo_glamping' => $request->tipo_glamping,
                'estado' => $request->estado,
                'fecha_reserva' => now(),
            ]);

            return redirect('/reserva')->with('success', 'Reserva creada correctamente');
        } catch (\Exception $e) {
            return redirect('/reserva')->with('error', 'Error al crear la reserva: ' . $e->getMessage());
        }
    }
}
