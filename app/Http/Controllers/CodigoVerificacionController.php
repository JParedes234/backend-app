<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\CodigoVerificacion;
use Illuminate\Container\Attributes\Log;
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

    public function verify(Request $request)
    {
        $codigoVerificacion = CodigoVerificacion::where('idcliente', $request->id)
                                ->orderBy('fechacaducidad', 'desc')
                                ->first();

        if (!$codigoVerificacion) {
            return response()->json(['error' => 'Código no encontrado'], 404);
        }

        if($codigoVerificacion->Codigo != $request->codigo) {
            return response()->json(['error' => 'Código incorrecto'], 401);
        }

        $tiempoRestante = now()->diffInMinutes($codigoVerificacion->FechaCaducidad);
        
        return response()->json(
            [
                'mensaje' => "Código encontrado",
                'minutos_restantes' => $tiempoRestante % 60
            ], 201);
    }
}
