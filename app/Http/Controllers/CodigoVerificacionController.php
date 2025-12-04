<?php

namespace App\Http\Controllers;

use App\Helpers\ApiResponse;
use App\Models\Cliente;
use App\Models\CodigoVerificacion;
use Illuminate\Container\Attributes\Log;
use Illuminate\Http\Request;

class CodigoVerificacionController extends Controller
{
    public function register(Request $request)
    {
        if (!$request->correo)
            return ApiResponse::error("El parámetro 'correo' es obligatorio.", 400);

        $cliente = Cliente::where('correo', $request->correo)
                    ->first();

        if (!$cliente) {
            return ApiResponse::error("El correo no esta registrado.", 404);
        }

        $codigo = rand(1000, 9999);
        $fechaCaducidad = now()->addMinutes(5)->toTimeString();

        $codigoVerificacion = CodigoVerificacion::create([
            'idCliente' => $cliente->id,
            'Codigo' => $codigo,
            'FechaCaducidad' => $fechaCaducidad,
        ]);

        return ApiResponse::success('Código de verificación generado y enviado.', [$codigoVerificacion]);
    }

    public function verify(Request $request)
    {
        $codigoVerificacion = CodigoVerificacion::where('idcliente', $request->id)
                                ->orderBy('fechacaducidad', 'desc')
                                ->first();

        if (!$codigoVerificacion) {
            return ApiResponse::error("El código ingresado no se ha encontrado.", 404);
        }

        if($codigoVerificacion->Codigo != $request->codigo) {
            return ApiResponse::error("El código ingresado no es válido.", 401);

        }

        $tiempoRestante = now()->diffInMinutes($codigoVerificacion->FechaCaducidad);

        if ($tiempoRestante < 0) {
            return ApiResponse::error("El código ha expirado.", 404);
        }

        $cliente = Cliente::where('id', $codigoVerificacion->idCliente)
                    ->first();
        
        return ApiResponse::success('Código verificado correctamente.', [$cliente]);
    }
}
