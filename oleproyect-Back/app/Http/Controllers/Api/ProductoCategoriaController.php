<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use App\Models\ProductoCategoria;
use Illuminate\Support\Facades\DB;

class ProductoCategoriaController extends Controller
{

    public function obtener(Request $request): JsonResponse
    {
        $id = $request->id;
        $result = DB::select('select * from administracion_producto_categoria where id_producto_categoria = ?', [$id]);
        return response()->json([
            'success' => true,
            'message' => 'Obtener registros!',
            'result' => $result
        ]);
    }

    public function listar()
    {
        $result = DB::select('CALL USP_ADMINISTRACION_PRODUCTO_CATEGORIA_LISTAR()');
        return response()->json([
            'success' => true,
            'message' => 'Listar registros',
            'result' => $result
        ]);
    }

    public function crear(Request $request): JsonResponse
    {
        // Log::channel('stderr')->info($request->Activo);
        $result = ProductoCategoria::create([
            'nombre'            => $request->nombre,
            'created_at'        => date("Y-m-d H:i:s"),
            'updated_at'        => date("Y-m-d H:i:s"),
            'Activo'            => $request->Activo,

        ]);
        return response()->json([
            'success' => true,
            'message' => 'Registro insertado',
            'result'  =>  $result
        ]);
    }

    public function actualizar(Request $request): JsonResponse
    {
        $id = $request->input('id');

        $result = ProductoCategoria::where('id_producto_categoria', $id)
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

        // Validar si la categoría tiene productos asociados
        $tieneProductos = DB::table('administracion_producto')
            ->where('id_producto_categoria', $id)
            ->where('Activo', 'S') // Solo productos activos si aplica
            ->exists();

        if ($tieneProductos) {
            return response()->json([
                'success' => false,
                'message' => 'No se puede eliminar la categoría porque tiene productos asociados',
                'result' => null
            ], 422); // Código 422 para indicar que no se puede procesar
        }

        // Validar también si tiene subcategorías (opcional)
        $tieneSubcategorias = DB::table('administracion_producto_categoria_sub')
            ->where('id_producto_categoria', $id)
            ->exists();

        if ($tieneSubcategorias) {
            return response()->json([
                'success' => false,
                'message' => 'No se puede eliminar la categoría porque tiene subcategorías asociadas',
                'result' => null
            ], 422);
        }


        $result = ProductoCategoria::where('id_producto_categoria', $id)->delete();

        return response()->json([
            'success' => true,
            'message' => 'Registro eliminado!',
            'result'  => $result
        ]);
    }

    public function listar_tipo()
    {
        $result = DB::table('administracion_producto_tipo')->get();
        return response()->json([
            'success' => true,
            'message' => 'Listar registros',
            'result' => $result
        ]);
    }
}
