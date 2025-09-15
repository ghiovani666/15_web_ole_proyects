<?php

namespace App\Http\Controllers\Web;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Gloudemans\Shoppingcart\Facades\Cart;
use Illuminate\Support\Facades\Lang;
use Session;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use Culqi\Culqi;

class CheckoutController  extends Controller
{

    public function index()
    {
        $listarDistritos = DB::table('ubigeo_peru_districts')->where('province_id', '1501')->where('department_id', '15')->get();
        return view('web.pages.web_checkout', [
            'cartItems' => Cart::content(),
            'listarDistritos' => $listarDistritos,
        ]);
    }

    public function obtener_id_cliente()
    {
        if (!Auth::check()) return null;
        $codigo =  DB::table('administracion_cliente')->select('id_cliente')->where('id_usuario', Auth::user()->id)->get();
        return $codigo[0]->id_cliente;
    }

    public function duplicateCodigoPedido($codigo_pedido)
    {
        $result = DB::select("CALL USP_WEB_OPE_PEDIDOS_CREAR_VALIDAR_CODIGO(?)", [$codigo_pedido]);
        return (count($result) ? $result[0]->valido : 0);
    }

    public function validar_codigo_pedido()
    {

        $count_ =  DB::table('ope_pedidos')->count();
        //============= CODIGO DE PEDIDO O REFERENCIA ===============
        do {
            // Código tipo B001-6CAR12 (letras + números)
            $codigo_pedido = 'PED-' . Str::upper(Str::random(6));
        } while (DB::table('ope_pedidos')->where('codigo_pedido', $codigo_pedido)->exists());

        //============= CODIGO DE BOLETA ===============
        $codigo_boleta_o_factura = 'B001-' . str_pad($count_, 8, '0', STR_PAD_LEFT);

        return ['codigo_pedido' => $codigo_pedido, 'codigo_boleta_o_factura' => $codigo_boleta_o_factura];
    }

    //=============================== PROCESOS DE PAGO CULQUI===============================
    //***************************************************************************** */

    public function generarFormularioCulqi(Request $request)
    {
        $this->validate($request, [
            'amount' => 'required|numeric|min:100',
            'email' => 'required|email'
        ]);

        // Generar número de orden válido para Culqi V4
        $codigoPedido = 'ord_test_' . time() . '_' . bin2hex(random_bytes(4));

        // Opcional: Guardar en sesión o base de datos temporalmente
        session(['culqi_order_temp' => $codigoPedido]);

        return response()->json([
            'publicKey' => config('services.culqi.public_key'),
            'amount' => $request->amount,
            'currency' => 'PEN',
            'order' => $codigoPedido, // Enviamos el número de orden
            'metadata' => [
                'origen' => 'web_checkout',
                'user_id' => auth()->check() ? auth()->id() : null,
                'user_email' => $request->email,
                'origen' => 'web_checkout'
            ]
        ]);
    }


    public function procesarTokenCulqi(Request $request)
    {
        // Validar token y order ID temporal
        $orderTemp = session('culqi_order_temp');

        $this->validate($request, [
            'token' => 'required',
            'email' => 'required|email',
            'amount' => 'required|numeric',
            'metadata' => 'nullable|array',
            'form_data' => 'required|array'
        ]);
        // Crear el pedido primero con los datos del formulario
        $codigo_ = $this->validar_codigo_pedido();
        $id_cliente_ = $this->obtener_id_cliente();

        $total = 0;
        $msg = "";
        $success = false;

        DB::beginTransaction();

        try {
            if (Cart::total() > 0) {

                $result = DB::select('CALL USP_WEB_OPE_PEDIDOS_CREAR(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)', [
                    $request->form_data['txt_nombre'],
                    $request->form_data['txt_apellido'],
                    $request->form_data['txt_email'],
                    $request->form_data['txt_direccion'],
                    $request->form_data['txt_dni'],
                    $request->form_data['txt_ruc'],
                    $request->form_data['cb_pais'],
                    $request->form_data['cb_ciudad'],
                    $request->form_data['cb_distrito'],
                    $codigo_["codigo_pedido"],
                    $codigo_["codigo_boleta_o_factura"],
                    $id_cliente_ ?? null,
                    isset($request->form_data['check_terminos']) ? 1 : 0,
                    isset($request->form_data['check_direccion_envio']) ? 1 : 0,
                    isset($request->form_data['check_privacidad_cliente']) ? 1 : 0,
                    $request->form_data['radio_metodo_pago']?? 0
                ]);

                $id_pedido = $result[0]->id_pedido;

                // Procesar el pago con Culqi
                $culqi = new Culqi([
                    'api_key' => config('services.culqi.secret_key')
                ]);

                $charge = $culqi->Charges->create([
                    "amount" => $request->amount,
                    "currency_code" => "PEN",
                    "email" => $request->email,
                    "source_id" => $request->token,
                    "description" => "Compra de productos - Pedido #" . $codigo_["codigo_pedido"],
                    "capture" => true,
                    "metadata" => array_merge($request->metadata ?? [], [
                        "pedido_id" => $id_pedido,
                        "codigo_pedido" => $codigo_["codigo_pedido"]
                    ])
                ]);


                $total = Cart::total();
                $cartItems = Cart::content();

                foreach ($cartItems as $cartItem) {
                    $source = $cartItem->options["img"];
                    $destinationDir = 'storage_cliente/producto_principal/';
                    $destination = $destinationDir . basename($source);

                    if (!is_dir($destinationDir)) {
                        mkdir($destinationDir, 0755, true);
                    }

                    copy($source, $destination);

                    DB::select('call USP_WEB_OPE_PEDIDOS_PRODUCTO_CREAR(?,?,?,?,?,?,?,?)', [
                        $result[0]->id_pedido,
                        $cartItem->id,
                        $cartItem->qty,
                        $cartItem->options["id_producto"],
                        $cartItem->options["img"],
                        $cartItem->name,
                        $cartItem->price,
                        $cartItem->options["descripcion"],
                    ]);
                }

                DB::commit();
                Cart::destroy();
                $msg = "Pedido creado correctamente";
                $success = true;

                // Actualizar el pedido con la información del pago
                DB::table('ope_pedidos')
                    ->where('id_pedido', $id_pedido)
                    ->update([
                        'pasarela_estado_pago' => 'completado',
                        'pasarela_metodo' => 'culqi',
                        'pasarela_id_transaccion' => $charge->id,
                        'pasarela_fecha_pago' => now(),
                        'pasarela_codigo_culqi' => $orderTemp,
                    ]);

                // ================= ENVIA CORREO DE CONFIRMACIÓN DE PEDIDO ==================
                $datosCorreo = [
                    'codigo_pedido' => $codigo_["codigo_pedido"],
                    'codigo_boleta_o_factura' => $codigo_["codigo_boleta_o_factura"],
                    'created_at' => now(),
                    'estado' => 2, // 2 = Pagado (1 era "Pendiente de pago")
                    'radio_metodo_pago' => $request->form_data['radio_metodo_pago'],
                    'direccion_envio_nombre' => $request->form_data['txt_nombre'] . ' ' . $request->form_data['txt_apellido'],
                    'direccion_envio_apellido' => $request->form_data['txt_apellido'],
                    'direccion_envio_correo' => $request->form_data['txt_email'],
                    'direccion_envio_ubicacion' => $request->form_data['txt_direccion'],
                    'direccion_envio_dni' => $request->form_data['txt_dni'],
                    'direccion_envio_ruc' => $request->form_data['txt_ruc'] ?? '',
                    'direccion_envio_pais' => $request->form_data['cb_pais'],
                    'direccion_envio_ciudad' => $request->form_data['cb_ciudad'],
                    'direccion_envio_distrito' => $request->form_data['cb_distrito'],
                    'productos' => $cartItems,
                    'total' => $total,
                    'id_transaccion' => $charge->id
                ];

                // Enviar correo al cliente
                Mail::to($request->form_data['txt_email'])
                    ->send(new \App\Mail\OrderConfirmationMail($datosCorreo));

                // Enviar notificación a ventas (opcional)
                Mail::to('ventas@capre.pe')
                    ->send(new \App\Mail\NotificationVentasMail($datosCorreo));

                // Limpiar datos temporales
                session()->forget('culqi_order_temp');
                 session()->forget('id_producto_temp');
            } else {
                $msg = "El carrito está vacío. Seleccione al menos un producto";
                $success = false;
            }
        } catch (\Exception $e) {
            Log::error('Error al procesar pedido: ' . $e->getMessage());
            $msg = "Ocurrió un error al procesar tu pedido. Por favor intenta nuevamente.";
            $success = false;
            DB::rollback();
        }
        return response()->json([
            'success' => $success,
            'message' => $msg,
            'result' => $success ? [$codigo_["codigo_pedido"], $total] : null,
        ]);
    }
    //========================================================================
    //***************************************************************************** */
}
