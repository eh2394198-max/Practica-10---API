<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use Illuminate\Http\Request;

class PedidoController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'items' => 'required|array',
            'total' => 'required|numeric'
        ]);

        $pedido = Pedido::create([
            'user_id' => $request->user()->id,
            'items'   => $request->items,
            'total'   => $request->total
        ]);

        return response()->json(['message' => 'Pedido guardado con éxito', 'pedido' => $pedido], 201);
    }
}