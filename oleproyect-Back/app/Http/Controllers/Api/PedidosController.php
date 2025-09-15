<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use App\Http\Resources\ClienteResource;
use App\Models\OpePedidos;
use App\Models\ProductoImagen;
use App\Models\ProductoFichaTecnica;
use Illuminate\Support\Facades\DB;
use PDO;

class PedidosController extends Controller
{

    public function obtener(Request $request) : JsonResponse
    {
        $id_pedido = $request->id_pedido;
        $result = DB::select('CALL USP_OPE_PEDIDOS_OBTENER(?)',[$id_pedido]);
        return response()->json([
            'success' => true,
            'message' => 'Listar detalle del OpePedidos',
            'result' => $result
        ]);
    }
    
    public function listar()
    {
        $result = DB::select('CALL USP_OPE_PEDIDOS_LISTAR()');
        return response()->json([
            'success' => true,
            'message' => 'Listar registros',
            'result' => $result
        ]);
    }

    public function listar_factura()
    {
        $result = DB::select('CALL USP_OPE_PEDIDOS_LISTAR_FACTURA()');
        return response()->json([
            'success' => true,
            'message' => 'Listar registros',
            'result' => $result
        ]);
    }
    
    public function eliminar(Request $request) : JsonResponse
    {
        $id = $request->input('id');
        $result = OpePedidos::where('id_pedido',$id)->delete();
 
        return response()->json([
            'success' => true,
            'message' => 'Registro eliminado!',
            'result'  => $result
        ]);
    }

    public function actualizar_estado_pedido(Request $request) : JsonResponse
    {
        $id_pedido = $request->input('id_pedido');
        $result = OpePedidos::where('id_pedido',$id_pedido)
                ->update([
                        'estado' => $request->estado,
                        'updated_at'      => date("Y-m-d H:i:s"),
                    ]);
 
        return response()->json([
            'success' => true,
            'message' => 'Registro actualizado',
            'result'  => $result
        ]);
    }
    public function actualizar_estado_devolucion(Request $request) : JsonResponse
    {
        $id_pedido = $request->input('id_pedido');
        $result = OpePedidos::where('id_pedido',$id_pedido)
                ->update([
                        'devolucion'        => $request->devolucion,
                        'updated_at'        => date("Y-m-d H:i:s"),
                    ]);
 
        return response()->json([
            'success' => true,
            'message' => 'Registro actualizado',
            'result'  => $result
        ]);
    }

    public function listar_filtro(Request $request)
    {
    try {
        // Parámetros de entrada
        $estado = $request->input('estado', 1); // 1 = Pendiente por defecto
        //$fechaDesde = $request->input('fecha_desde');
        //$fechaHasta = $request->input('fecha_hasta');
            $fechaDesde = null;
            $fechaHasta = null;

        // Usar conexión PDO directamente para manejar múltiples resultados
        $pdo = DB::connection()->getPdo();
        
        // Preparar la llamada al procedimiento
        $stmt = $pdo->prepare("CALL USP_OPE_PEDIDOS_LISTAR_FILTRAR(?, ?, ?)");
        $stmt->execute([$estado, $fechaDesde, $fechaHasta]);
        
        // Obtener el primer conjunto de resultados (pedidos)
        $pedidos = $stmt->fetchAll(PDO::FETCH_OBJ);
        
        // Avanzar al siguiente conjunto de resultados (contadores)
        $stmt->nextRowset();
        $contadores = $stmt->fetchAll(PDO::FETCH_OBJ)[0] ?? null;
        
        return response()->json([
            'success' => true,
            'data' => [
                'pedidos' => $pedidos,
                'contadores' => $contadores,
                'filtros_aplicados' => [
                    'estado' => $estado,
                    'fecha_desde' => $fechaDesde,
                    'fecha_hasta' => $fechaHasta
                ]
            ]
        ]);
        

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener los pedidos',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function actualizar_comprobante_conforme(Request $request) : JsonResponse
    {
        $id_pedido = $request->input('id_pedido');
        $result = OpePedidos::where('id_pedido',$id_pedido)
                ->update([
                        'comprobante_conforme'     => $request->comprobante_conforme,
                        'updated_at'               => date("Y-m-d H:i:s"),
                    ]);
 
        return response()->json([
            'success' => true,
            'message' => 'Registro actualizado',
            'result'  => $result
        ]);
    }


}