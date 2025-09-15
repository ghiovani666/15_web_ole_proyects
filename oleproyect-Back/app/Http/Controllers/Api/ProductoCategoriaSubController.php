<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use App\Models\ProductoCategoriaSub;
use Illuminate\Support\Facades\DB;

class ProductoCategoriaSubController extends Controller
{

    public function obtener(Request $request): JsonResponse
    {
        $id = $request->id;
        $result = DB::select('select * from administracion_producto_categoria_sub where id_producto_categoria_sub = ?', [$id]);
        return response()->json([
            'success' => true,
            'message' => 'Obtener registros!',
            'result' => $result
        ]);
    }

    public function listar()
    {
        $result = DB::select('CALL USP_ADMINISTRACION_PRODUCTO_CATEGORIA_SUB_LISTAR()');
        return response()->json([
            'success' => true,
            'message' => 'Listar registros',
            'result' => $result
        ]);
    }

    public function crear(Request $request): JsonResponse
    {
        // Log::channel('stderr')->info($request->Activo);
        $result = ProductoCategoriaSub::create([
            'id_producto_categoria'   => $request->id_producto_categoria,
            'nombre'                  => $request->nombre,
            'created_at'              => date("Y-m-d H:i:s"),
            'updated_at'              => date("Y-m-d H:i:s"),
            'Activo'                  => $request->Activo,

        ]);
        return response()->json([
            'success' => true,
            'message' => 'Registro insertado',
            'result'  =>  $result
        ]);
    }

    public function actualizar(Request $request): JsonResponse
    {
        Log::channel('stderr')->info("Aqui" . json_encode($request->all()));
        $id = $request->input('id');

        $result = ProductoCategoriaSub::where('id_producto_categoria_sub', $id)
            ->update([
                'nombre'          => $request->nombre,
                'updated_at'      => date("Y-m-d H:i:s"),
                'Activo'          => $request->Activo,
            ]);

        return response()->json([
            'success' => true,
            'message' => 'Registro actualizado',
            'result'  => $result
        ]);
    }

    public function eliminar(Request $request): JsonResponse
    {
        $id = $request->input('id');

        // Validar si la subcategoría tiene productos asociados
        $tieneProductos = DB::table('administracion_producto')
            ->where('id_producto_categoria_sub', $id)
            ->exists();

        if ($tieneProductos) {
            return response()->json([
                'success' => false,
                'message' => 'No se puede eliminar la subcategoría porque tiene productos asociados',
                'result' => null
            ], 422);
        }

        // Si no tiene productos asociados, proceder con la eliminación
        $result = ProductoCategoriaSub::where('id_producto_categoria_sub', $id)->delete();

        return response()->json([
            'success' => true,
            'message' => 'Subcategoría eliminada correctamente',
            'result' => $result
        ]);
    }

    public function listar_obtener(Request $request)
    {
        $id_producto_categoria = $request->id_producto_categoria;
        $result = DB::select('CALL USP_ADMINISTRACION_PRODUCTO_CATEGORIA_SUB_LISTAR_OBTENER(?)', [$id_producto_categoria]); //'CALL USP_ADMINISTRACION_PRODUCTO_CATEGORIA_SUB_LISTAR()');
        return response()->json([
            'success' => true,
            'message' => 'Listar registros',
            'result' => $result
        ]);
    }
}
