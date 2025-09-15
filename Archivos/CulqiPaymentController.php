<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Culqi\Culqi;
use Gloudemans\Shoppingcart\Facades\Cart;
use App\Models\Order;
use App\Models\OrderDetail;
use Carbon\Carbon;
use Dotenv\Exception\ValidationException;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;

class CulqiPaymentController extends Controller
{

    public function generateOrder()
    {
        try {
            // 1. Obtener y validar API Key
            $apiKey = trim(config('services.culqi.secret_key'));
            if (empty($apiKey)) {
                throw new \Exception('API Key no configurada');
            }

            Log::info('API Key usada: ' . $apiKey);

            // 2. Preparar datos de la tarjeta
            $futureYear = Carbon::now()->addYear()->year;
            $uniqueId = uniqid();

            $req_body = [
                "card_number" => "4111111111111111",  // Tarjeta de prueba
                "cvv" => "123",
                "email" => "culqi{$uniqueId}@culqi.com",
                "expiration_month" => "7",
                "expiration_year" => $futureYear,
                "fingerprint" => $uniqueId,
                "metadata" => ["dni" => "71702935"]
            ];

            Log::info('Solicitud a Culqi: ' . json_encode($req_body));

            // 3. Configurar cliente HTTP
            $client = new Client([
                'base_uri' => 'https://api.culqi.com/v2/charges',
                'timeout'  => 10,
            ]);

            $headers = [
                'Authorization' => 'Bearer pk_test_rKVnWyH0sIFGkFy5',
                'Content-Type' => 'application/json',
            ];

            // 4. Enviar solicitud
            $response = $client->post('tokens', [
                'headers' => $headers,
                'json' => $req_body,
                'http_errors' => false
            ]);

            $statusCode = $response->getStatusCode();
            $body = json_decode($response->getBody(), true);

            Log::info('Respuesta de Culqi - Status: ' . $statusCode . ', Body: ' . json_encode($body));

            // 5. Manejar respuesta
            if ($statusCode === 201) { // 201 Created es el código esperado
                return response()->json([
                    'success' => true,
                    'token' => $body['id'],
                    'object' => $body['object'],
                    'creation_date' => $body['creation_date']
                ]);
            } else {
                $errorMsg = $body['merchant_message'] ?? 'Error desconocido al generar token';
                throw new \Exception($errorMsg, $statusCode);
            }
        } catch (\Exception $e) {
            Log::error('Error en generateOrder: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
                'error_code' => $e->getCode()
            ], $e->getCode() >= 400 && $e->getCode() < 500 ? $e->getCode() : 400);
        }
    }



    public function showCheckout()
    {
        $rsaPublicKey = file_get_contents(storage_path('app/culqi_rsa_public.key'));
        // Verificar que hay productos en el carrito
        // if (Cart::count() <= 0) {
        //     return redirect()->route('cart.index')->with('error', 'No hay productos en el carrito');
        // }

        return view('web.checkout', [
            'publicKey' => config('services.culqi.public_key'),
            'rsaPublicKey' => $rsaPublicKey,
            'rsaId' => env('CULQI_RSA_ID'), // El hash ba29a588-88d1-4663-b53e-61994ebf050d
            'amount' => Cart::total() * 100,

            'email' => auth()->check() ? auth()->user()->email : '',
            'cartItems' => Cart::content()
        ]);
    }

    public function processPayment(Request $request)
    {

        Log::channel('stderr')->info("test-Aquii" . json_encode($request->all()));

        $validated = $request->validate([
            'token' => 'required',
            'amount' => 'required|numeric|min:1',
            'email' => 'required|email',
            'payment_method' => 'required',
            'user_data' => 'required|array'
        ]);

        $culqi = new Culqi([
            'api_key' => config('services.culqi.secret_key')
        ]);

        try {
            // Crear el cargo en Culqi
            $chargeData = [
                "amount" => $validated['amount'],
                "currency_code" => "PEN",
                "email" => $validated['email'],
                "source_id" => $validated['token'],
                "description" => "Compra desde " . config('app.name'),
                "metadata" => [
                    "payment_method" => $validated['payment_method']
                ]
            ];

            $charge = $culqi->Charges->create($chargeData);

            // Crear la orden en la base de datos
            $order = $this->createOrder($validated['user_data'], $charge->id, $validated['payment_method']);

            // Vaciar el carrito
            Cart::destroy();

            return response()->json([
                'success' => true,
                // 'order_id' => $order->id,
                'charge' => $charge
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }



    // En tu controlador o ruta API
    public function procesarPago(Request $request)
    {

        Log::channel('stderr')->info("test" . json_encode($request->all()));
        try {
            $culqi = new Culqi(['api_key' => config('services.culqi.secret_key')]);

            $charge = $culqi->Charges->create([
                "amount" => $request->amount * 100, // Convertir a centimos
                "currency_code" => "PEN",
                "email" => $request->email,
                "source_id" => $request->token,
                "capture" => true,
                "description" => "Compra en " . config('app.name'),
                "metadata" => [
                    "order_id" => "ord_" . uniqid()
                ]
            ]);

            // Aquí procesar la orden (vaciar carrito, etc.)
            Cart::destroy();

            return response()->json([
                'success' => true,
                'charge_id' => $charge->id
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }


    protected function createOrder($userData, $transactionId, $paymentMethod)
    {
        /*
        $order = Order::create([
            'user_id' => auth()->id(),
            'transaction_id' => $transactionId,
            'payment_method' => $paymentMethod,
            'total' => Cart::total(),
            'subtotal' => Cart::subtotal(),
            'tax' => Cart::tax(),
            'status' => 'pending',
            'shipping_address' => $userData['txt_direccion'],
            'billing_address' => $userData['txt_direccion'],
            'customer_name' => $userData['txt_nombre'] . ' ' . $userData['txt_apellido'],
            'customer_email' => $userData['txt_email'],
            'customer_phone' => $userData['txt_telefono'] ?? null,
            'customer_dni' => $userData['txt_dni'],
            'customer_ruc' => $userData['txt_ruc'] ?? null,
            'shipping_method' => $userData['radio_metodo_envio'] ?? 'standard',
            'shipping_cost' => $this->calculateShippingCost($userData['radio_metodo_envio'] ?? 'standard'),
            'invoice_type' => $userData['cb_metodo_pago'] ?? 'B'
        ]);

        // Agregar los detalles del pedido
        foreach (Cart::content() as $item) {
            OrderDetail::create([
                'order_id' => $order->id,
                'product_id' => $item->id,
                'product_name' => $item->name,
                'price' => $item->price,
                'quantity' => $item->qty,
                'subtotal' => $item->price * $item->qty
            ]);
        }

        return $order;

        */
    }

    protected function calculateShippingCost($method)
    {
        switch ($method) {
            case 'urgent':
                return 10.00;
            case 'next_day':
                return 15.00;
            default:
                return 0.00;
        }
    }

    // ... (mantén los métodos handleWebhook, handleSuccessfulCharge, etc. que ya tienes)
    public function handleWebhook(Request $request)
    {
        // Verificar firma del webhook
        $culqiSignature = $request->header('Culqi-Signature');
        $generatedSignature = hash_hmac('sha256', $request->getContent(), config('services.culqi.webhook_secret'));

        if ($culqiSignature !== $generatedSignature) {
            return response()->json(['error' => 'Invalid signature'], 401);
        }

        $event = $request->all();

        // Procesar diferentes eventos
        switch ($event['type']) {
            case 'charge.succeeded':
                $this->handleSuccessfulCharge($event['data']);
                break;
            case 'charge.failed':
                $this->handleFailedCharge($event['data']);
                break;
            case 'charge.expired':
                $this->handleExpiredCharge($event['data']);
                break;
        }

        return response()->json(['status' => 'success']);
    }

    protected function handleSuccessfulCharge($charge)
    {
        // Lógica para pago exitoso
        logger()->info('Pago exitoso', $charge);
    }

    protected function handleFailedCharge($charge)
    {
        // Lógica para pago fallido
        logger()->error('Pago fallido', $charge);
    }

    protected function handleExpiredCharge($charge)
    {
        // Lógica para pago expirado (Yape, etc.)
        logger()->warning('Pago expirado', $charge);
    }
}
