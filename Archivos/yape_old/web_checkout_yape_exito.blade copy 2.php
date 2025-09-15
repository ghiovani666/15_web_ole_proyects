@extends('web.base')

@section('head_page')
<link rel="stylesheet" href="{{ URL::asset('template4/assets/css/comprando.css') }}">




@endsection

@cookieconsentscripts

@section('content')
@include('web.partials.breadcrumb')

<div class="cart-box-main">
    <div class="container-fluid mt-2">
        <form id="saveService" class="needs-validation" novalidate>
            @csrf
            <div class="row">


                <div class="col-lg-5">
                    <div class="card shadow-sm sticky-top" style="top: 6rem;">
                        <div class="card-header bg-white">
                            <h4 class="mb-0"><i class="fas fa-shopping-bag me-2 text-primary"></i>
                                <span class="ml-2">Tu Pedido</span>
                            </h4>
                        </div>
                        <div class="card-body mt-2">
                            <div class="mb-4">
                                <h6 class="mb-3">Lista de Compras</h6>
                                <ul class="list-group list-group-flush">
                                    @foreach($cartItems as $cartItem)
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="my-0">{{ $cartItem->name }}</h6>
                                            <small class="text-muted">Cantidad: {{ $cartItem->qty }}</small>
                                        </div>
                                        <span class="text-muted">S/ {{ number_format($cartItem->price * $cartItem->qty, 2) }}</span>
                                    </li>
                                    @endforeach
                                </ul>
                            </div>

                            <hr>

                            <div class="mb-3">
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Subtotal</span>
                                    <span class="fw-bold">S/ {{ Cart::subtotal() }}</span>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Descuento</span>
                                    <span>S/ 0.00</span>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Cupón de descuento</span>
                                    <span>S/ 0.00</span>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Impuesto IGV (18%)</span>
                                    <span class="fw-bold">S/ {{ number_format(Cart::tax(), 2) }}</span>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Envío</span>
                                    <span class="envio-costo text-success fw-bold">GRATIS</span>
                                </div>
                            </div>

                            <hr class="my-4">

                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h4 class="mb-0">Total</h4>
                                <h4 class="mb-0 text-primary">S/ <span id="total-price">{{ Cart::total() }}</span></h4>
                            </div>

                            <button type="submit" class="btn btn-primary btn-lg w-100 py-3">
                                <i class="fas fa-paper-plane me-2"></i> Confirmar Pedido {{ uniqid() }} - {{ config("app.name") }}
                            </button>
                            <p class="mt-3 text-center text-muted"><small>Al confirmar, aceptas nuestros <a href="#">Términos y Condiciones</a></small></p>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

@endsection









@section('footer_page')
<script src="https://checkout.culqi.com/js/v4"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const publicKey = "{{ config('services.culqi.public_key') }}";
        const rsaId = "{{ env('CULQI_RSA_ID') }}";
        // Versión directa (para desarrollo)
        const rsaPublicKey = `{!! str_replace('\\n', "\n", env('CULQI_RSA_PUBLIC_KEY')) !!}`;


        if (typeof Culqi !== 'undefined') {
            // 1. Asignación DIRECTA de claves (¡CRÍTICO!)
            Culqi.publicKey = publicKey;
            Culqi.rsaPublicKey = rsaPublicKey;
            Culqi.xculqirsaid = rsaId;

            // 2. Configuración de opciones
            Culqi.options({
                lang: 'auto',
                installments: true,
                modal: true,
                paymentMethods: {
                    tarjeta: true,
                    yape: true,
                    billetera: true,
                    bancaMovil: true,
                    agente: true,
                    cuotealo: true,
                },
            });

            // 3. Manejo del formulario - PREVENIR COMPORTAMIENTO POR DEFECTO
            const form = document.getElementById('saveService');
            form.addEventListener('submit', function(e) {
                e.preventDefault(); // ¡Esto es esencial!

                // Convertir total a centavos
                const totalText = document.getElementById('total-price').innerText;
                const total = parseFloat(totalText.replace('S/ ', '').replace(',', ''));
                const amount = Math.round(total * 100);

                console.log('%c [test]-148', 'font-size:13px; background:pink; color:#bf2c9f;', rsaId)
                console.log('%c [test]-150', 'font-size:13px; background:pink; color:#bf2c9f;', rsaPublicKey)
                // Configurar transacción
                Culqi.settings({
                    title: 'Mi Tienda', // Título simple
                    currency: 'PEN', // Moneda fija (Soles Peruanos)
                    amount: 1000, // Monto fijo en centimos (equivale a S/ 10.00)
                    order: 'ord_test_123', // ID de orden fijo con formato válido
                });

                // Abrir Culqi
                Culqi.open();
            });

        } else {
            console.error('Culqi no está disponible');
        }
    });


    // Manejar la respuesta de Culqi
    function culqi() {
        if (Culqi.token) {
            console.log('%c [test]-190', 'font-size:13px; background:pink; color:#bf2c9f;', Culqi.token)
            // Mostrar loader

        } else if (Culqi.error) {
            console.log('%c [test]-194', 'font-size:13px; background:pink; color:#bf2c9f;', Culqi.error)
        }
    }
</script>
@endsection