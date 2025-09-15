<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class IzipayService
{

    protected $apiUrl;
    protected $privateKey;

    public function __construct()
    {
        $this->apiUrl = config('izipay.env') === 'production'
            ? 'https://api.micuentaweb.pe'
            : 'https://api.micuentaweb.pe'; // Usualmente sandbox y prod son iguales, confirmar con docs.

        $this->privateKey = config('izipay.private_key');
    }

    public function createYapePayment(array $data)
    {
        $url = config('izipay.base_url') . '/api-payment/V4/Charge/CreatePayment';

        $payload = [
            'amount' => $data['amount'], // En céntimos: 1000 = S/10.00
            'currency' => $data['currency'],
            'orderId' => $data['order_id'],
            'formAction' => 'PAYMENT',
            'customer' => [
                'email' => $data['email'],
            ],
            'paymentForms' => [
                ['paymentFormCode' => 'YAPE'] // Solo Yape
            ]
        ];

   
        $response = Http::withBasicAuth(config('izipay.private_key'), '')->post($url, $payload);
        // var_dump($response->json()['answer']['formToken']);
        // exit;
        if ($response->successful()) {
            return $response->json()['answer']['formToken'];
        }

        throw new \Exception('Error al generar pago Izipay: ' . $response->body());
    }


    public function createPayment(array $data)
    {
        $response = Http::withBasicAuth($this->privateKey, '')
            ->post($this->apiUrl . '/api-payment/V4/Charge/CreatePayment', [
                'amount' => $data['amount'],
                'currency' => 'PEN',
                'orderId' => $data['order_id'],
                'customer' => [
                    'email' => $data['email'],
                ],
                'formAction' => 'PAYMENT',
                'transactionOptions' => [
                    'cardOptions' => [
                        'installmentNumber' => 1
                    ]
                ],
                'paymentForms' => [
                    ['paymentFormCode' => 'SINGLE']
                ],
                'metadata' => [
                    'user_id' => $data['user_id'] ?? null
                ]
            ]);

        if ($response->successful()) {
            return $response->json();
        }

        throw new \Exception('Error al generar el pago con Izipay: ' . $response->body());
    }
    
}
