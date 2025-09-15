<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\OfertaDelDia;
use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class OfertaDelDiaController extends Controller
{
    /**
     * Obtener una oferta específica
     */
    public function obtener(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id_oferta_dia' => 'required|integer|exists:oferta_del_dia,id_oferta_dia'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Error de validación',
                'errors' => $validator->errors()
            ], 422);
        }

        $id = $request->id_oferta_dia;
        $result = DB::select('CALL USP_WEB_OFERTAS_DEL_DIA_OBTENER(?)', [$id]);
        return response()->json([
            'success' => true,
            'message' => 'Obtener registros!',
            'data' => $result
        ]);
    }

    /**
     * Listar todas las ofertas
     */
    public function listar()
    {
        $ofertas = OfertaDelDia::with('producto')
            ->orderBy('start_time', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $ofertas
        ]);
    }

    /**
     * Crear una nueva oferta
     */
    public function crear(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id_producto' => 'required|exists:administracion_producto,id_producto',
            'nombre_oferta' => 'required|string|max:255',
            'precio_original' => 'required|numeric|min:0',
            'precio_oferta' => 'required|numeric|min:0',
            'start_time' => 'required|date',
            'end_time' => 'required|date|after:start_time',
            'cantidad_disponible' => 'required|integer|min:1',
            'Activo' => 'required|in:S,N'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Error de validación',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // Convertir las fechas al formato MySQL
            $startTime = date('Y-m-d H:i:s', strtotime($request->start_time));
            $endTime = date('Y-m-d H:i:s', strtotime($request->end_time));

            DB::select('CALL USP_WEB_OFERTAS_DEL_DIA(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)', [
                'INSERT',
                null,
                $request->id_producto,
                $request->nombre_oferta,
                $request->precio_oferta,
                $request->precio_original,
                $startTime,
                $endTime,
                $request->cantidad_disponible,
                $request->Activo,
                $request->id_membresia ?? null,

                $request->segundo_id_producto ?? null,
                $request->segundo_nombre_oferta ?? null,
                $request->segundo_precio_oferta ?? null,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Oferta creada exitosamente'
            ]);
        } catch (\Exception $e) {
            Log::channel('stderr')->error("Error al crear oferta: " . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al crear la oferta',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Actualizar una oferta existente
     */
    public function actualizar(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id_oferta_dia' => 'required|integer|exists:oferta_del_dia,id_oferta_dia',
            'id_producto' => 'required|exists:administracion_producto,id_producto',
            'nombre_oferta' => 'required|string|max:255',
            'precio_original' => 'required|numeric|min:0',
            'precio_oferta' => 'required|numeric|min:0',
            'start_time' => 'required|date',
            'end_time' => 'required|date|after:start_time',
            'cantidad_disponible' => 'required|integer|min:1',
            'Activo' => 'required|in:S,N'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Error de validación',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            DB::select('CALL USP_WEB_OFERTAS_DEL_DIA(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)', [
                'UPDATE',
                $request->id_oferta_dia,
                $request->id_producto,
                $request->nombre_oferta,
                $request->precio_oferta,
                $request->precio_original,
                $request->start_time,
                $request->end_time,
                $request->cantidad_disponible,
                $request->Activo,
                $request->id_membresia ?? null,

                $request->segundo_id_producto ?? null,
                $request->segundo_nombre_oferta ?? null,
                $request->segundo_precio_oferta ?? null,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Oferta actualizada exitosamente'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar la oferta',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Eliminar una oferta
     */
    public function eliminar(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id_oferta_dia' => 'required|integer|exists:oferta_del_dia,id_oferta_dia'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Error de validación',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            DB::select('CALL USP_WEB_OFERTAS_DEL_DIA(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?,?)', [
                'DELETE',
                $request->id_oferta_dia,

                null,
                null,
                null,
                null,
                null,

                null,
                null,
                null,
                null,
                null,
                null,

                null
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Oferta eliminada exitosamente'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar la oferta',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Desactivar una oferta
     */
    public function desactivar(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id_oferta_dia' => 'required|integer|exists:oferta_del_dia,id_oferta_dia'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Error de validación',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            DB::select('CALL USP_WEB_OFERTAS_DEL_DIA(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?,?)', [
                'DEACTIVATE',
                $request->id_oferta_dia,
                null,
                null,
                null,

                null,
                null,
                null,
                null,
                null,

                null,
                null,
                null,
                null

            ]);

            return response()->json([
                'success' => true,
                'message' => 'Oferta desactivada exitosamente'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al desactivar la oferta',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Listar productos disponibles para ofertas
     */
    public function listarProductos()
    {
        $productos = Producto::where('Activo', 'S')
            ->select('id_producto', 'nombre', 'precio', 'url_imagen')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $productos
        ]);
    }
}
