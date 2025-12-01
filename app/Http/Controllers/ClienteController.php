<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    public function register(Request $request)
    {
        $cliente = Cliente::create([
            'nombres' => $request->nombres,
            'correo' => $request->correo,
            'passwordd' => $request->passwordd,
        ]);

        return response()->json(['cliente' => $cliente], 201);
    }

    public function login(Request $request)
    {

        $cliente = Cliente::where('correo', $request->correo)
                    ->where('passwordd', $request->passwordd)
                    ->first();

        if (!$cliente) {
            return response()->json(['message' => 'Credenciales incorrectas'], 401);
        }

        return response()->json(['cliente' => $cliente]);
    }
}
