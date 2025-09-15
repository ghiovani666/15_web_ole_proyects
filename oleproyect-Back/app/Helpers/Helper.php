<?php

namespace App\Helpers;

use App\Models\Producto;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Gloudemans\Shoppingcart\Facades\Cart;
use Illuminate\Support\Facades\Log;

class Helper
{
    // public static function shout(string $string)
    // {
    //     return strtoupper($string);
    // }
    //    // Defines a static function that accepts two string parameters and returns a concatenated string
    //    public static function full_name($first_name,$last_name) {
    //     return $first_name . ', '. $last_name;   
    // }

    /**
     * Determina si un producto llega hoy o mañana según su hora de corte de promoción
     * 
     * @param int $idProducto ID del producto a consultar
     * @return string "Llega hoy" o "Llega mañana"
     */

    public static function corteTiempoPromocion($idProducto)
    {
        $producto = Producto::find($idProducto);
        if (!$producto) {
            return "Producto no encontrado";
        }
        $cutoffTime = $producto->corte_tiempo_promocion ?? '15:00:00';
        $now = Carbon::now();
        $cutoff = Carbon::today()->setTimeFromTimeString($cutoffTime);
        return $now->lt($cutoff) ? "Llega hoy" : "Llega mañana";
    }

    static function footer_()
    {
        $footerData = DB::table('web_footer')->whereIn('id_footer', array(1))->get();
        return $footerData;
    }
    static function slider_()
    {
        $dataRow = DB::table('web_slider')->whereIn('id_slider', array(4))->get();
        return $dataRow;
    }
    static function cart_heder()
    {
        $hederData = Cart::content();
        return $hederData;
    }

    static function cantidadProducto($codigo_pedido)
    {
        $cantidad  = DB::table('ope_pedidos AS PED')
            ->join('ope_pedidos_producto AS PRO', 'PED.id_pedido', '=', 'PRO.id_pedido')
            ->select(
                'PRO.pro_cantidad'
            )
            ->where('PED.codigo_pedido', $codigo_pedido)
            ->get()
            ->sum(function ($item) {
                return $item->pro_cantidad;
            });

        $total  = DB::table('ope_pedidos AS PED')
            ->join('ope_pedidos_producto AS PRO', 'PED.id_pedido', '=', 'PRO.id_pedido')
            ->select(
                'PRO.pro_precio',
                'PRO.pro_cantidad'
            )
            ->where('PED.codigo_pedido', $codigo_pedido)
            ->get()
            ->sum(function ($item) {
                return $item->pro_precio * $item->pro_cantidad;
            });

        return ['cantidad' => $cantidad, 'total' => $total];
    }

    static function sumaTotalProducto()
    {
        $hederData = Cart::content();
        return $hederData;
    }
}
