<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CalculoEnvioController extends Controller
{
    /*
    public function calcular(Request $request)
    {
        $validator = $request->validate([
            'productos' => 'required|array',
            'productos.*.peso' => 'required|numeric|min:0.001',
            'distrito' => 'required|string'
        ]);

        $productosJson = json_encode($request->productos);
        $distrito = $request->distrito;

        $result = DB::select('CALL USP_WEB_OFERTAS_CALCULAR_COSTO_TOTAL(?, ?, @subtotal, @costo_envio, @total, @envio_gratis, @bono_oferta)', [
            $productosJson, $distrito
        ]);

        $results = DB::select('SELECT @subtotal as subtotal, @costo_envio as costo_envio, @total as total, @envio_gratis as envio_gratis, @bono_oferta as bono_oferta');

        return response()->json([
            'success' => true,
            'result' => $results[0]
        ]);
    }
    */
}