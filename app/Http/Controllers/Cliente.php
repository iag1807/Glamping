<?php
namespace App\Http\Controllers;

use App\Http\Requests\ClienteRequest;
use App\Models\Cliente as ClienteModel;
use Illuminate\Http\Request;

class Cliente extends Controller
{
    /**
     * Muestra el formulario para crear un cliente
     */
    public function index()
    {
        return view('cliente');
    }

    /**
     * Guarda un nuevo cliente con validación
     */
    public function store(ClienteRequest $request)
    {
        try {
            $cliente = ClienteModel::create([
                'nombres' => $request->nombres,
                'apellidos' => $request->apellidos,
                'tipo_documento' => $request->tipo_documento,
                'numero_documento' => $request->numero_documento,
                'telefono' => $request->telefono,
                'direccion' => $request->direccion,
                'genero' => $request->genero,
                'estado' => 'activo',
            ]);

            return redirect('/cliente')->with('success', 'Cliente registrado correctamente');
        } catch (\Exception $e) {
            return redirect('/cliente')->with('error', 'Error al registrar el cliente: ' . $e->getMessage());
        }
    }
}
