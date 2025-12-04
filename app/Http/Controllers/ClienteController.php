<?php

namespace App\Http\Controllers;

use App\Helpers\ApiResponse;
use App\Models\Cliente;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    public function register(Request $request)
    {
        if (!$request->nombres)
            return ApiResponse::error("Faltan campos obligatorios. El campo 'nombres' es obligatorio.", 400);

        if (!$request->correo)
            return ApiResponse::error("Faltan campos obligatorios. El campo 'correo' es obligatorio.", 400);

        if (!$request->passwordd)
            return ApiResponse::error("Faltan campos obligatorios. El campo 'passwordd' es obligatorio.", 400);

        $cliente = Cliente::where('correo', $request->correo)
                    ->first();

        if ($cliente)
            return ApiResponse::error("El correo electronico ya está registrado.", 409);

        $nuevoCliente = Cliente::create([
            'nombres' => $request->nombres,
            'correo' => $request->correo,
            'passwordd' => $request->passwordd,
        ]);

        return ApiResponse::success('Cliente registrado exitosamente.', [$nuevoCliente]);
    }

    public function login(Request $request)
    {

        if (!$request->correo || !$request->passwordd)
            return ApiResponse::error("El correo electrónico y la contraseña son obligatorios.", 400);

        $cliente = Cliente::where('correo', $request->correo)
                    ->where('passwordd', $request->passwordd)
                    ->first();

        if (!$cliente) {
            return ApiResponse::error("Correo electrónico o contraseña incorrectos.", 401);
        }

        return ApiResponse::success('Inicio de sesión exitoso.', [$cliente]);
    }
}
