@extends('web.base')

<!-- Contenido en el Head de la pagina -->
@section('head_page')
<!-- extras -->
<style>

</style>
@endsection


<!-- @if(!Auth::check())
<script>
    //Es libre por ahora
    window.location.href = '/';
</script>
@endif -->

<!-- COOKIES AND POLICE : HEADER-->
@cookieconsentscripts
<!-- Contenido en el Body -->
@section('content')
<div class="">

    <!-- Start All Title Box -->
    @include('web.partials.breadcrumb')
    <!-- End All Title Box -->

    <!-- Start Order Completion -->
    <div class="order-completion-box-main">
        <div class="container-fluid">
            <div class="order-completion-page">
                <div class="row justify-content-center">
                    <div class="col-lg-12 col-md-12">
                        <div class="order-confirmation-card card border-success">
                            <div class="card-header bg-success text-white clsAlineandoTituloFinaliza">
                                <h5 class="mb-0"><i class="fa fa-check-circle"></i> ¡Pedido Completado!</h3>
                            </div>

                            <div class="card-body">
                                <!-- Order Summary -->
                                <div class="order-summary mb-4 p-3 border rounded">
                                    <h5 class="text-primary"><i class="fa fa-file-text-o"></i> Detalles del Pedido</h4>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <p><strong>Referencia:</strong> {{$codigo_pedido}}</p>
                                                <p><strong>Método de pago:</strong> Transferencia bancaria</p>
                                            </div>
                                            <div class="col-md-6">
                                                <p><strong>Método de envío:</strong> Envío provincia - Agencia Shalom y Marvisur</p>
                                                <p><small class="text-muted">* Todos los envíos a provincia son pago a destino. El cobro del delivery es por dejar el pedido a la agencia.</small></p>
                                            </div>
                                        </div>
                                </div>

                                <!-- Payment Instructions -->
                                <div class="payment-instructions mb-4 p-3 border rounded bg-light">
                                    <h5 class="text-primary"><i class="fa fa-bank"></i> Instrucciones de Pago</h4>
                                        <p class="lead">Por favor realice una transferencia bancaria con los siguientes datos:</p>

                                        <div class="payment-details">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="payment-item p-2 mb-2 border-bottom">
                                                        <h5 class="text-success fs-13">Importe a pagar</h5>
                                                        <p class="display-6">S/ {{$total}}</p>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="payment-item p-2 mb-2 border-bottom">
                                                        <h5 class="text-success fs-13">Titular de la cuenta</h5>
                                                        <p>Capre Perús SAC</p>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="payment-methods mt-3">
                                                <h5><i class="fa fa-credit-card"></i> Métodos de pago disponibles:</h5>

                                                <!-- Yape/Plin -->
                                                <div class="method-card card mb-2">
                                                    <div class="card-header py-2" data-toggle="collapse" href="#yapeDetails" style="cursor: pointer;">
                                                        <h6 class="mb-0"><i class="fa fa-mobile"></i> Yape/Plin</h6>
                                                    </div>
                                                    <div id="yapeDetails" class="collapse show">
                                                        <div class="card-body py-2">
                                                            <p class="mb-1"><strong>Número:</strong> 998445355</p>
                                                            <p class="mb-0"><strong>A nombre de:</strong> Capre Perú</p>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- BCP -->
                                                <div class="method-card card mb-2">
                                                    <div class="card-header py-2" data-toggle="collapse" href="#bcpDetails" style="cursor: pointer;">
                                                        <h6 class="mb-0"><i class="fa fa-university"></i> Banco BCP</h6>
                                                    </div>
                                                    <div id="bcpDetails" class="collapse show">
                                                        <div class="card-body py-2">
                                                            <p class="mb-1"><strong>Cuenta en soles:</strong> 193-2440178-0-61</p>
                                                            <p class="mb-1"><strong>CCI:</strong> 002-193-002440178-0-61-14</p>
                                                            <p class="mb-0"><strong>A nombre de:</strong> Capre Perú</p>
                                                            <p class="mb-0"><strong>RUC:</strong> 20602470882</p>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Interbank -->
                                                <div class="method-card card mb-2">
                                                    <div class="card-header py-2" data-toggle="collapse" href="#interbankDetails" style="cursor: pointer;">
                                                        <h6 class="mb-0"><i class="fa fa-university"></i> Interbank</h6>
                                                    </div>
                                                    <div id="interbankDetails" class="collapse">
                                                        <div class="card-body py-2">
                                                            <p class="mb-1"><strong>Cuenta en soles:</strong> 200-300402792-0</p>
                                                            <p class="mb-0"><strong>A nombre de:</strong> Capre Perú</p>
                                                            <p class="mb-0"><strong>RUC:</strong> 20602470882</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="important-notes mt-3 p-3 bg-warning-light border border-warning rounded">
                                                <h5><i class="fa fa-exclamation-circle"></i> Importante:</h5>
                                                <ul class="mb-1">
                                                    <li>Incluya el número de referencia <strong>{{$codigo_pedido}}</strong> en el detalle de la transferencia.</li>
                                                    <li>Envíe su voucher de pago a: <a href="mailto:pedidos@capre.pe">pedidos@capre.pe</a></li>
                                                </ul>
                                                <p class="mb-0"><strong>Su pedido será enviado tan pronto como recibamos su pago. </strong> <p class="text-danger">Le hemos enviado el pedido a su correo electrónico @</p></p>
                                            </div>
                                        </div>
                                </div>

                                <!-- Next Steps -->
                                <div class="next-steps mb-4 p-3 border rounded">
                                    <h5 class="text-primary"><i class="fa fa-truck"></i> ¿Qué sigue?</h4>
                                        <ol>
                                            <li>Realice el pago según las instrucciones anteriores</li>
                                            <li>Envíe el comprobante a nuestro correo</li>
                                            <li>Recibirá una confirmación de pago</li>
                                            <li>Prepararemos su pedido para envío</li>
                                        </ol>
                                </div>

                                <!-- Customer Support -->
                                <div class="support-box text-center p-3 bg-light rounded">
                                    <h4 class="text-primary"><i class="fa fa-question-circle"></i> ¿Necesita ayuda?</h4>
                                    <p>Nuestro equipo de atención al cliente está listo para ayudarle.</p>
                                    <a href="/web_contact" class="btn btn-outline-primary">
                                        <i class="fa fa-envelope"></i> Contáctenos
                                    </a>
                                </div>
                            </div>

                            <!-- Registration CTA -->
                            <div class="card-footer text-center bg-light">
                                <div class="registration-cta">
                                    <h4 class="h4 mb-3"><i class="fa fa-user-plus"></i> Ahorre tiempo en su próximo pedido</h4>
                                    <p class="mb-3">Regístrese ahora y disfrute de una experiencia de compra más rápida.</p>
                                    <a href="/registration" class="btn btn-success">Registrarse</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Order Completion -->

    <style>
        .order-confirmation-card {
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .payment-item h5 {
            font-size: 1rem;
            margin-bottom: 0.3rem;
        }

        .method-card .card-header {
            background-color: #f8f9fa;
        }

        .bg-warning-light {
            background-color: #fff8e1;
        }

        .bg-success-light {
            background-color: #e8f5e9;
        }

        .registration-cta {
            padding: 15px;
            border-radius: 5px;
        }

        .clsAlineandoTituloFinaliza {
            padding: 15px 10px 15px 10px;

            & h3,
            h5 {
                color: #fff;
            }
        }
    </style>



</div>
@endsection
<!-- COOKIES AND POLICE: FOOTER -->
@cookieconsentview
@section('footer_page')


<script>
    toastr.success("Su pedido ya se encuentra en proceso!");
</script>
@endsection