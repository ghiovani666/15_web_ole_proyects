<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CostoEnvio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class CostoEnvioController extends Controller
{
    /*
    public function listar()
    {
        $costos = CostoEnvio::orderBy('distrito', 'asc')->get();
        return response()->json(['success' => true, 'result' => $costos]);
    }

    public function crear(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'distrito' => 'required|string|max:100|unique:costo_envios,distrito',
            'costo_base' => 'required|numeric|min:0',
            'costo_por_kg' => 'required|numeric|min:0',
            'monto_minimo_envio_gratis' => 'required|numeric|min:0',
            'activo' => 'boolean'
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        DB::select('CALL USP_WEB_OFERTAS_GESTION_COSTO_ENVIOS(?, ?, ?, ?, ?, ?, ?)', [
            'INSERT',
            null,
            $request->distrito,
            $request->costo_base,
            $request->costo_por_kg,
            $request->monto_minimo_envio_gratis,
            $request->activo ?? true
        ]);

        return response()->json(['success' => true, 'message' => 'Costo de envío creado']);
    }

    public function actualizar(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'distrito' => 'required|string|max:100|unique:costo_envios,distrito,'.$id,
            'costo_base' => 'required|numeric|min:0',
            'costo_por_kg' => 'required|numeric|min:0',
            'monto_minimo_envio_gratis' => 'required|numeric|min:0',
            'activo' => 'boolean'
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        DB::select('CALL USP_WEB_OFERTAS_GESTION_COSTO_ENVIOS(?, ?, ?, ?, ?, ?, ?)', [
            'UPDATE',
            $id,
            $request->distrito,
            $request->costo_base,
            $request->costo_por_kg,
            $request->monto_minimo_envio_gratis,
            $request->activo
        ]);

        return response()->json(['success' => true, 'message' => 'Costo de envío actualizado']);
    }

    public function eliminar($id)
    {
        DB::select('CALL USP_WEB_OFERTAS_GESTION_COSTO_ENVIOS(?, ?, ?, ?, ?, ?, ?)', [
            'DELETE',
            $id,
            null,
            null,
            null,
            null,
            null
        ]);

        return response()->json(['success' => true, 'message' => 'Costo de envío eliminado']);
    }

    */
}