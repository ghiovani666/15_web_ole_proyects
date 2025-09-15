<?php

namespace App\Http\Controllers\Web;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\OpePedidos;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Gloudemans\Shoppingcart\Facades\Cart;
use Session;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class PedidosController  extends Controller
{

    public function fun_listar_pedidos($page, $page_size)
    {
        $idUsuario =  isset(Auth::user()->id) ? Auth::user()->id : 0;
        $result = DB::select('CALL USP_WEB_OPE_PEDIDO_LISTAR(?,?,?)', [$page, $page_size, $idUsuario]);
        return $result;
    }

    public function listar_pedidos(Request $request)
    {
        $page = $request->get('page', 1); // Default to page 1 if not set

        $page_size = 6; // Set the number of records per page
        $dataResult = $this->fun_listar_pedidos($page, $page_size);
        $ProductsComprasArrays = [];

        foreach ($dataResult as $user) {
            $key = json_encode([
                'codigo_pedido'             => $user->codigo_pedido,
                'created_at'                => $user->created_at,
                'id_pedido'                 => $user->id_pedido,
                'subido_comprobante_url'    => $user->subido_comprobante_url,
                'comprobante_conforme'      => $user->comprobante_conforme,

            ]);

            $ProductsComprasArrays[$user->id_pedido][$key][] = $user;
        }
        $totalPosts = $dataResult[0]->cantidad??null;    
        $totalPages = ceil($totalPosts / $page_size);
        return view('web.pages.ope_pedidos')->with(compact('ProductsComprasArrays', 'page', 'page_size', 'totalPages'));
    }

    function listar_pedidos_paginar(Request $request)
    {
        // Log::channel('stderr')->info($Products);
        if ($request->ajax()) {
            $page = $request->get('page', 1); // Default to page 1 if not set
            $page_size = 6; // Set the number of records per page
            $dataResult = $this->fun_listar_pedidos($page, $page_size);
            $ProductsComprasArrays = [];
    
            foreach ($dataResult as $user) {
                $key = json_encode([
                    'codigo_pedido' => $user->codigo_pedido,
                     'created_at' => $user->created_at,
                    'id_pedido' => $user->id_pedido,
                    'subido_comprobante_url' => $user->subido_comprobante_url,


                ]);
    
                $ProductsComprasArrays[$user->id_pedido][$key][] = $user;
            }
            $totalPosts = $dataResult[0]->cantidad;    
            $totalPages = ceil($totalPosts / $page_size);

            return view('web.pages.pedidos.ajax.open_pedidos', compact('ProductsComprasArrays', 'page', 'page_size', 'totalPages'))->render();
        }
    }

    function listar_pedidos_obtener(Request $request)
    {

        if ($request->ajax()) {
            $id_producto = $request->get('id_producto');
            $id_pedido = $request->get('id_pedido');

            $obtenerProducto = DB::select('CALL USP_WEB_OPE_PEDIDO_DETALLE(?,?)', [$id_pedido, $id_producto]); //id_producto
            $obtenerFichaTecnica = DB::select('CALL USP_WEB_OPE_PEDIDO_FICHA_TECNICA(?,?)', [$id_pedido, $id_producto]); //id_producto

            return view(
                'web.pages.pedidos.ajax.open_pedidos_detalle',
                compact('obtenerFichaTecnica', 'obtenerProducto')
            )->render();
        }
    }

    public function uploadPaymentProof(Request $request, OpePedidos $order)
    {
        // dd($order->id_pedido);
        // exit;
        $request->validate([
            'subido_comprobante_url' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048'
        ]);

        try {
            // Eliminar comprobante anterior si existe
            if ($order->subido_comprobante_url) {
                Storage::delete('public/comprobantes/' . $order->subido_comprobante_url);
            }

            // Guardar nuevo comprobante
            $file = $request->file('subido_comprobante_url');
            $filename = 'payment_' . $order->id . '_' . time() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('public/comprobantes', $filename);

            // Actualizar registro en BD
            $order->update([
                'subido_comprobante_url' => $filename,
                'subido_comprobante_estatus' => 2,//En revision
                'subido_comprobante_fecha' => now()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Comprobante subido correctamente',
                'file' => $filename
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al subir el comprobante: ' . $e->getMessage()
            ], 500);
        }
    }

}
