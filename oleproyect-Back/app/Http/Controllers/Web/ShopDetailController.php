<?php

namespace App\Http\Controllers\Web;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Gloudemans\Shoppingcart\Facades\Cart;
use Session;
use Illuminate\Support\Facades\Log;

class ShopDetailController  extends Controller
{


    public function web_shopDetail($id)
    {
        $obtenerDetalleProducto = DB::select('CALL USP_WEB_PRODUCTO_OBTENER(?)', [$id]); //id_producto
        $listaImagen = DB::select('CALL USP_WEB_PRODUCTO_OBTENER_IMAGENES(?)', [$id]); //id_producto

        $obtenerFichaTecnica = DB::select('CALL USP_WEB_PRODUCTO_OBTENER_FICHA_TECNICA(?)', [$id]); //id_producto
        $listProductosQuePuedenIteresarte = DB::select('CALL USP_WEB_PRODUCTO_LISTAR()');
        $listaFotosSecundario = DB::table('administracion_producto_fotos')->where('id_producto', '=', $id)->get();

        $listaDepartamentos = DB::select('CALL USP_WEB_OPE_ENVIO_DEPARTAMENTOS');



        return view('web.pages.web_shopDetail')
            ->with(compact(
                'obtenerFichaTecnica',
                'listProductosQuePuedenIteresarte',
                'obtenerDetalleProducto',
                'listaImagen',
                'listaDepartamentos',
            ));
    }

    private function calcularIgv($total)
    {
        $subtotal =  $total / (config('peru.igv_rate') + 1);
        $igv_rate = config('peru.igv_rate') * $subtotal;

        return [
            'subtotal' => round($subtotal, 2),
            'igv' => round($igv_rate, 2),
            'total' => round($total, 2),
        ];
    }

    public function web_shopDetail_agragar(Request $request)
    {

        $cantidad = $request->cantidad;
        $codigo_producto = $request->codigo_producto;
        $is_estado = substr($codigo_producto, 0, 1);

        $query  = DB::table('administracion_producto AS P')
            ->leftJoin('administracion_producto_imagen AS IMA', 'P.id_producto', '=', 'IMA.id_producto');

        if ($is_estado == 'P') {
            $query
                ->select('P.nombre', 'P.precio', 'P.url_imagen', 'P.codigo_producto', 'P.id_producto', 'P.descripcion')
                ->where('P.codigo_producto', $codigo_producto);
        }

        if ($is_estado == 'S') {
            $query
                ->select('IMA.titulo AS nombre', 'IMA.precio', 'IMA.url_imagen', 'IMA.codigo_producto', 'IMA.id_producto', 'IMA.descripcion')
                ->where('IMA.codigo_producto', $codigo_producto);
        }

        $products = $query->get();
        $subtotal = $products[0]->precio * $cantidad;
        $resultados = $this->calcularIgv($subtotal);

        session(['id_producto_temp' => $products[0]->id_producto]);

        Cart::add(
            $products[0]->codigo_producto,
            $products[0]->nombre,
            $cantidad,
            $products[0]->precio,
            [
                'img'               => $products[0]->url_imagen,
                'codigo_producto'   => $codigo_producto, //sirve para registrar el prooducto, tanto principal o secundario
                'id_producto'       => $products[0]->id_producto, //Sirve para referenciar la ficha tecnica
                'descripcion'       => $products[0]->descripcion,
                'descripcion_t_igv' =>$resultados["igv"],
            ]//{{$cartItem->options->img}}
        );



        

       

        return response()->json([
            'status' => 'success',
            'message' => 'Se agrego en el carrito de compras',
            'result' => [
                'descripcion_cantidad' => $cantidad,
                'descripcion_precio' => $products[0]->precio,
                'descripcion_nombre' => $products[0]->nombre,
                'descripcion_imagen' => $products[0]->url_imagen,
                'descripcion_total' => $cantidad * $products[0]->precio,

                'detalle_cantidad' => Cart::count(),
                'detalle_total' => Cart::total(),

                'descripcion_t_subtotal' => $resultados["subtotal"],
                'descripcion_t_igv' => $resultados["igv"],
                'descripcion_t_total' => $resultados["total"]


            ],
        ]);
    }

    public function web_shopDetail_lista()
    {
        $cartItems = Cart::content();

        return view('web.pages.web_shopDetail_lista')
            ->with(compact('cartItems'));
    }

    public function web_shopDetail_eliminar(Request $request)
    {
        $id_producto = $request->id_producto;
        Cart::remove($id_producto);
        return true;
    }

    public function web_shopDetail_actualizar(Request $request)
    {
        $id_producto = $request->id_producto;
        $cantidad = $request->cantidad;
        Cart::update($id_producto, $cantidad);
        return true;
    }
}
