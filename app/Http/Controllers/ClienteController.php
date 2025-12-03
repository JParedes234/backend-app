<?php

namespace App\Http\Controllers;

use App\Helpers\ApiResponse;
use App\Models\Cliente;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    public function register(Request $request)
    {
        $request->validate([
            'nombres' => 'required|string|max:255',
            'correo' => 'required|email',
            'passwordd' => 'required|string',
        ]);

        $cliente = Cliente::create([
            'nombres' => $request->nombres,
            'correo' => $request->correo,
            'passwordd' => $request->passwordd,
        ]);

        return ApiResponse::success('Cliente registrado exitosamente.', [$cliente]);
    }

    public function login(Request $request)
    {

        $cliente = Cliente::where('correo', $request->correo)
                    ->where('passwordd', $request->passwordd)
                    ->first();

        if (!$cliente) {
            return response()->json(['message' => 'Credenciales incorrectas'], 401);
        }

        // return ApiResponse::success('Cliente creado correctamente', [$cliente]);
        return response()->json(['cliente' => $cliente]);
    }
}
