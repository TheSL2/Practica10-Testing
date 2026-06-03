<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PedidoController
{
    public function store(Request $request)
    {
        $items = $request->input('items', []);

        return response()->json([
            'message' => 'Pedido recibido y procesado con éxito en Laravel',
            'items_procesados' => is_array($items) ? count($items) : 0
        ], 201);
    }
}