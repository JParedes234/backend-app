<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\CodigoVerificacion;
use Illuminate\Http\Request;

class CodigoVerificacionController extends Controller
{
    public function register(Request $request)
    {
        $cliente = Cliente::where('correo', $request->correo)
                    ->first();

        if (!$cliente) {
            return response()->json(['error' => 'Correo no esta registrado'], 404);
        }

        $codigo = rand(1000, 9999);
        $fechaCaducidad = now()->addMinutes(5)->toTimeString();

        $codigoVerificacion = CodigoVerificacion::create([
            'idCliente' => $cliente->id,
            'Codigo' => $codigo,
            'FechaCaducidad' => $fechaCaducidad,
        ]);

        return response()->json(['codigoverificacion' => $codigoVerificacion], 201);
    }
}
