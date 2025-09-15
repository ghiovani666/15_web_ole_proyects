@extends('web.base')

@section('head_page')
<link rel="stylesheet" href="{{ URL::asset('template4/assets/css/comprando.css') }}">

<style>
    /* Estilos para validación */
    .is-valid {
        border-color: #28a745 !important;
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 8 8'%3e%3cpath fill='%2328a745' d='M2.3 6.73L.6 4.53c-.4-1.04.46-1.4 1.1-.8l1.1 1.4 3.4-3.8c.6-.63 1.6-.27 1.2.7l-4 4.6c-.43.5-.8.4-1.1.1z'/%3e%3c/svg%3e");
        background-repeat: no-repeat;
        background-position: right calc(0.375em + 0.1875rem) center;
        background-size: calc(0.75em + 0.375rem) calc(0.75em + 0.375rem);
    }

    .is-invalid {
        border-color: #dc3545 !important;
    }

    .border-success {
        border-color: #28a745 !important;
    }

    .border-danger {
        border-color: #dc3545 !important;
        animation: pulse 0.5s;
    }

    @keyframes pulse {
        0% {
            transform: scale(1);
        }

        50% {
            transform: scale(1.01);
        }

        100% {
            transform: scale(1);
        }
    }

    /* Mejora para los checkboxes */
    .option-item.invalid {
        border-color: #dc3545;
        background-color: rgba(220, 53, 69, 0.05);
    }

    /* Estilo para los campos inválidos */
    .was-validated .form-control:invalid,
    .was-validated .form-select:invalid,
    .was-validated .form-check-input:invalid {
        border-color: #dc3545;
    }

    .was-validated .form-check-input:invalid~.form-check-label {
        color: #dc3545;
    }
</style>


<style>
    .form-check.d-flex.align-items-center label,
    .form-check.d-flex.align-items-center input {
        cursor: pointer;
    }

    .list-group-flush .list-group-item {
        border-bottom: 1px solid rgba(0, 0, 0, .125);
        padding: 1rem 0;
    }

    .list-group-flush .list-group-item:last-child {
        border-bottom: none;
    }

    .radio-tile-group {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    .input-container {
        position: relative;
    }

    .input-container input[type="radio"] {
        position: absolute;
        height: 100%;
        width: 100%;
        margin: 0;
        cursor: pointer;
        z-index: 2;
        opacity: 0;
    }

    .radio-tile {
        display: flex;
        align-items: center;
        border: 2px solid #e0e0e0;
        border-radius: 8px;
        padding: 1rem;
        transition: all 0.3s ease;
        background-color: #fff;
    }

    .radio-tile:hover {
        border-color: #0d6efd;
        box-shadow: 0 0 8px rgba(13, 110, 253, 0.2);
    }

    .input-container input[type="radio"]:checked+.radio-tile {
        border-color: #0d6efd;
        box-shadow: 0 0 8px rgba(13, 110, 253, 0.4);
        background-color: #e9f0ff;
    }

    .radio-tile .icon-and-text {
        display: flex;
        align-items: center;
    }

    .radio-tile .icon-and-text i {
        font-size: 1.5rem;
        color: #6c757d;
        margin-right: 1rem;
    }
</style>


<style>
    .check-options-container {
        background-color: #f8f9fa;
        padding: 1.5rem;
        border-radius: 8px;
    }

    .option-item {
        padding: 0.75rem 2rem;
        background-color: white;
        border-radius: 6px;
        border: 1px solid #e9ecef;
        transition: all 0.2s ease;
    }

    .option-item:hover {
        border-color: #adb5bd;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
    }

    .option-content {
        flex: 1;
        margin-left: 2rem;
    }

    .form-check-input {
        width: 1.2em;
        height: 1.2em;
        margin-top: 0.2em !important;
    }

    .form-check-input:checked {
        background-color: #0d6efd;
        border-color: #0d6efd;
    }

    .alert {
        border-left: 4px solid #0d6efd;
    }
</style>

@endsection

@cookieconsentscripts

@section('content')
@include('web.partials.breadcrumb')

<div class="cart-box-main">
    <div class="container-fluid mt-2">
        <form id="saveService" class="needs-validation" novalidate>
            @csrf
            <div class="row">
                <div class="col-lg-7">
                    <div class="card mb-4 shadow-sm">
                        <div class="card-header bg-white">
                            <h4 class="mb-0"><i class="fas fa-truck me-2 text-primary"></i>
                                <span class="ml-2">Datos de Envío y Facturación</span>
                            </h4>
                        </div>
                        <div class="card-body mt-2">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="txt_nombre" class="form-label">Nombre <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="txt_nombre" name="txt_nombre" required>
                                    <div class="invalid-feedback">Por favor ingrese su nombre.</div>
                                </div>
                                <div class="col-md-6">
                                    <label for="txt_apellido" class="form-label">Apellido <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="txt_apellido" name="txt_apellido" required>
                                    <div class="invalid-feedback">Por favor ingrese su apellido.</div>
                                </div>
                                <div class="col-12">
                                    <label for="txt_email" class="form-label">Correo electrónico <span class="text-danger">*</span></label>
                                    <input type="email" class="form-control" id="txt_email" name="txt_email" required>
                                    <div class="invalid-feedback">Por favor ingrese un correo válido.</div>
                                </div>
                                <div class="col-12">
                                    <label for="txt_direccion" class="form-label">Dirección <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="txt_direccion" name="txt_direccion" required>
                                    <div class="invalid-feedback">Por favor ingrese su dirección.</div>
                                </div>
                                <div class="col-md-6">
                                    <label for="txt_dni" class="form-label">DNI/CE <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="txt_dni" name="txt_dni" required>
                                    <div class="invalid-feedback">Por favor ingrese su DNI/CE.</div>
                                </div>
                                <div class="col-md-6">
                                    <label for="txt_ruc" class="form-label">Número de RUC (Opcional)</label>
                                    <input type="text" class="form-control" id="txt_ruc" name="txt_ruc">
                                </div>
                                <div class="col-md-4">
                                    <label for="cb_pais" class="form-label">País <span class="text-danger">*</span></label>
                                    <select class="form-control" id="cb_pais" name="cb_pais" required>
                                        <option value="" selected disabled>Seleccione...</option>
                                        <option value="PERÚ">Perú</option>
                                    </select>
                                    <div class="invalid-feedback">Seleccione un país.</div>
                                </div>
                                <div class="col-md-4">
                                    <label for="cb_ciudad" class="form-label">Ciudad <span class="text-danger">*</span></label>
                                    <select class="form-control" id="cb_ciudad" name="cb_ciudad" required>
                                        <option value="" selected disabled>Seleccione...</option>
                                        <option value="LIMA">Lima</option>
                                    </select>
                                    <div class="invalid-feedback">Seleccione una ciudad.</div>
                                </div>
                                <div class="col-md-4">
                                    <label for="cb_distrito" class="form-label">Distrito <span class="text-danger">*</span></label>
                                    <select class="form-control" id="cb_distrito" name="cb_distrito" required>
                                        <option value="" selected disabled>Seleccione...</option>
                                        @foreach ($listarDistritos as $items)
                                        <option value="{{ $items->name }}">{{ $items->name }}</option>
                                        @endforeach
                                    </select>
                                    <div class="invalid-feedback">Seleccione un distrito.</div>
                                </div>
                            </div>
                            <hr class="my-4">
                            <div class="col-12">
                                <label for="cb_metodo_pago" class="form-label">Tipo de Comprobante <span class="text-danger">*</span></label>
                                <select class="form-control" id="cb_metodo_pago" name="cb_metodo_pago" required>
                                    <option value="B">Boleta</option>
                                    <option value="F">Factura</option>
                                </select>
                            </div>
                            <hr class="my-4">

                            <div class="check-options-container">
                                <!-- Términos y condiciones -->
                                <div class="form-check d-flex align-items-start mb-3 option-item">
                                    <input class="form-check-input mt-1 " type="checkbox" id="check_terminos" name="check_terminos" required>
                                    <div class="option-content">
                                        <label class="form-check-label" for="check_terminos">
                                            Acepto los <a href="javascript:void(0);" class="text-primary" onclick="operModalDocument(2)">términos y condiciones</a>
                                            y la <a href="#" class="text-primary" onclick="operModalDocument(3)">política de privacidad</a>
                                            <span class="text-danger">*</span>
                                        </label>
                                        <div class="invalid-feedback mt-1">Debe aceptar los términos y condiciones.</div>
                                    </div>
                                </div>

                                <!-- Dirección de envío -->
                                <div class="form-check d-flex align-items-start mb-3 option-item">
                                    <input class="form-check-input mt-1 " type="checkbox" id="check_direccion_envio" name="check_direccion_envio">
                                    <div class="option-content">
                                        <label class="form-check-label" for="check_direccion_envio">
                                            La dirección de envío es la misma que mi dirección de facturación
                                        </label>
                                        <small class="text-muted d-block mt-1">(Si no marca esta opción, deberá proporcionar una dirección de facturación diferente)</small>
                                    </div>
                                </div>

                                <!-- Privacidad de datos -->
                                <div class="form-check d-flex align-items-start mb-3 option-item">
                                    <input class="form-check-input mt-1 " type="checkbox" id="check_privacidad_cliente" name="check_privacidad_cliente">
                                    <div class="option-content">
                                        <label class="form-check-label" for="check_privacidad_cliente">
                                            He leído y acepto la política de privacidad de los datos del cliente
                                        </label>
                                    </div>
                                </div>

                                <!-- Nota informativa -->
                                <div class="alert alert-light border mt-3">
                                    <div class="d-flex align-items-start">
                                        <i class="fas fa-info-circle text-primary mt-1 mr-3"></i>
                                        <div>
                                            <small class="text-muted">
                                                Los datos personales que nos facilitas se utilizan para atender consultas, tramitar pedidos o permitir el acceso a información específica.
                                                Tienes derecho a modificar y eliminar toda la información personal en la sección <strong>"Mi Cuenta"</strong>.
                                            </small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="card mb-4 shadow-sm">
                        <div class="card-header bg-white">
                            <h4 class="mb-0">
                                <i class="fas fa-credit-card me-2 text-primary"></i>
                                <span>Método de Pago</span>
                            </h4>
                        </div>
                        <div class="card-body mt-2">
                            <div class="radio-tile-group">
                                <div class="input-container">
                                    <input type="radio" name="radio_metodo_pago" id="rd_pago_credito" value="credit" checked required>
                                    <div class="radio-tile">
                                        <div class="icon-and-text">
                                            <i class="fas fa-credit-card"></i>
                                            <div>
                                                <h6 class="mb-0">Tarjeta de crédito</h6>
                                                <small class="text-muted">Pago seguro con tarjeta de crédito</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="input-container">
                                    <input type="radio" name="radio_metodo_pago" id="rd_pago_debito" value="debit" required>
                                    <div class="radio-tile">
                                        <div class="icon-and-text">
                                            <i class="fas fa-credit-card"></i>
                                            <div>
                                                <h6 class="mb-0">Tarjeta de débito</h6>
                                                <small class="text-muted">Pago directo desde tu cuenta</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="input-container">
                                    <input type="radio" name="radio_metodo_pago" id="rd_pago_paypal" value="paypal" required>
                                    <div class="radio-tile">
                                        <div class="icon-and-text">
                                            <i class="fab fa-paypal"></i>
                                            <div>
                                                <h6 class="mb-0">PayPal</h6>
                                                <small class="text-muted">Pago seguro a través de PayPal</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="input-container">
                                    <input type="radio" name="radio_metodo_pago" id="rd_pago_transfer_bancaria" value="transfer" required>
                                    <div class="radio-tile">
                                        <div class="icon-and-text">
                                            <i class="fas fa-university"></i>
                                            <div>
                                                <h6 class="mb-0">Transferencia bancaria, Yape o Plin</h6>
                                                <small class="text-muted">Transferencia directa a nuestra cuenta</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div id="transferInfo" class="alert alert-light mt-3" style="display: none;">
                                <small>El detalle se muestra al confirmar el pedido. Por favor, transfiera el importe de la factura a nuestra cuenta bancaria. Recibirá nuestra confirmación de pedido por correo electrónico con los datos bancarios y el número de pedido. Los bienes se reservarán 1 día para usted y procederemos con el pedido inmediatamente tras la recepción del pago. <a href="#">Más información</a></small>
                            </div>
                        </div>
                    </div>

                    <div class="card shadow-sm">
                        <div class="card-header bg-white">
                            <h4 class="mb-0">
                                <i class="fas fa-shipping-fast me-2 text-primary"></i>

                                <span>Método de Envío</span>

                            </h4>
                        </div>
                        <div class="card-body mt-2">
                            <div class="radio-tile-group">
                                <div class="input-container">
                                    <input type="radio" name="radio_metodo_envio" id="rd_entrega_estandar" value="standard" checked>
                                    <div class="radio-tile">
                                        <div class="icon-and-text">
                                            <i class="fas fa-box"></i>
                                            <div>
                                                <div class="d-flex justify-content-between w-100 align-items-center">
                                                    <h6 class="mb-0">Entrega estándar</h6>
                                                    <span class="text-success fw-bold">GRATIS</span>
                                                </div>
                                                <small class="text-muted">(3-7 días hábiles)</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="input-container">
                                    <input type="radio" name="radio_metodo_envio" id="rd_entrega_urgente" value="urgent">
                                    <div class="radio-tile">
                                        <div class="icon-and-text">
                                            <i class="fas fa-rocket"></i>
                                            <div>
                                                <div class="d-flex justify-content-between w-100 align-items-center">
                                                    <h6 class="mb-0">Entrega urgente</h6>
                                                    <span class="fw-bold">S/ 10.00</span>
                                                </div>
                                                <small class="text-muted">(2-4 días hábiles)</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="input-container">
                                    <input type="radio" name="radio_metodo_envio" id="rd_entrega_dia_habil" value="next_day">
                                    <div class="radio-tile">
                                        <div class="icon-and-text">
                                            <i class="fas fa-clock"></i>
                                            <div>
                                                <div class="d-flex justify-content-between w-100 align-items-center">
                                                    <h6 class="mb-0">Siguiente día hábil</h6>
                                                    <span class="fw-bold">S/ 15.00</span>
                                                </div>
                                                <small class="text-muted">Entrega al día siguiente</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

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
                                <i class="fas fa-paper-plane me-2"></i> Confirmar Pedido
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

@cookieconsentview

@section('footer_page')
<script>
    // Función para mostrar alertas de campos obligatorios
    function showRequiredAlerts() {
        let missingFields = [];

        // Lista de textos no deseados a filtrar
        const unwantedTexts = ['q', 'Search', 'I agree to the', 'privacy policy'];
        // Verificar campos de texto obligatorios
        const requiredInputs = document.querySelectorAll('input[required], select[required]');
        requiredInputs.forEach(input => {
            if (!input.value.trim()) {
                const label = document.querySelector(`label[for="${input.id}"]`);
                if (label) {
                    // Obtener solo el texto visible del label
                    let labelText = label.innerText.replace(/\*/g, '').trim();
                    // Eliminar textos no deseados específicos
                    unwantedTexts.forEach(text => {
                        labelText = labelText.replace(text, '').trim();
                    });
                    if (labelText) missingFields.push(labelText);
                } else if (!unwantedTexts.includes(input.name)) {
                    missingFields.push(input.name);
                }
            }
        });

        // Verificar checkboxes obligatorios
        const requiredCheckboxes = document.querySelectorAll('input[type="checkbox"][required]');
        requiredCheckboxes.forEach(checkbox => {
            if (!checkbox.checked) {
                const label = document.querySelector(`label[for="${checkbox.id}"]`);
                if (label) {
                    // Manejo especial para el checkbox de términos
                    if (checkbox.id === 'check_terminos') {
                        missingFields.push('Acepto los términos y condiciones');
                    } else {
                        // Para otros checkboxes, obtener texto limpio
                        let labelText = label.innerText.replace(/\*/g, '').trim();
                        unwantedTexts.forEach(text => {
                            labelText = labelText.replace(text, '').trim();
                        });
                        if (labelText) missingFields.push(labelText);
                    }
                } else if (!unwantedTexts.includes(checkbox.name)) {
                    missingFields.push(checkbox.name);
                }
            }
        });

        // Verificar radios obligatorios
        const requiredRadios = document.querySelectorAll('input[type="radio"][required]');
        if (requiredRadios.length > 0 && !document.querySelector(`input[name="${requiredRadios[0].name}"]:checked`)) {
            const cardHeader = document.querySelector(`input[name="${requiredRadios[0].name}"]`).closest('.card').querySelector('.card-header h4');
            if (cardHeader) {
                missingFields.push(cardHeader.textContent.trim());
            }
        }

        // Filtrar y formatear resultados finales
        missingFields = [...new Set(missingFields)]
            .filter(text => text && !unwantedTexts.includes(text))
            .map(text => `• ${text}`);

        // Mostrar alerta si faltan campos
        if (missingFields.length > 0) {
            Swal.fire({
                icon: 'error',
                title: 'Campos obligatorios faltantes',
                html: `Por favor complete los siguientes campos obligatorios:<br><br>${missingFields.join('<br>')}`,
                confirmButtonText: 'Entendido',
                scrollbarPadding: false
            });

            // Desplazarse al primer campo faltante
            const firstMissing = document.querySelector('input:invalid, select:invalid, input[type="checkbox"][required]:not(:checked)');
            if (firstMissing) {
                firstMissing.scrollIntoView({
                    behavior: 'smooth',
                    block: 'center'
                });
                firstMissing.focus();
                // Resaltar temporalmente el campo
                firstMissing.style.boxShadow = '0 0 0 0.25rem rgba(220,53,69,.25)';
                setTimeout(() => firstMissing.style.boxShadow = '', 2000);
            }

            return false;
        }

        return true;
    }
    // Validación mejorada del formulario
    (function() {
        'use strict';

        const form = document.getElementById('saveService');

        form.addEventListener('submit', function(event) {
            // Validación estándar de Bootstrap
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
                showRequiredAlerts();
            }

            form.classList.add('was-validated');
        }, false);

        // Validación en tiempo real para campos requeridos
        document.querySelectorAll('input[required], select[required]').forEach(el => {
            el.addEventListener('change', function() {
                if (this.value.trim()) {
                    this.classList.remove('is-invalid');
                    this.classList.add('is-valid');
                } else {
                    this.classList.remove('is-valid');
                    this.classList.add('is-invalid');
                }
            });
        });

        // Validación en tiempo real para checkboxes requeridos
        document.querySelectorAll('input[type="checkbox"][required]').forEach(el => {
            el.addEventListener('change', function() {
                const container = this.closest('.option-item');
                if (this.checked) {
                    container.classList.remove('border-danger');
                    container.classList.add('border-success');
                } else {
                    container.classList.remove('border-success');
                    container.classList.add('border-danger');
                }
            });
        });

        // Validación en tiempo real para radios requeridos
        document.querySelectorAll('input[type="radio"][required]').forEach(el => {
            el.addEventListener('change', function() {
                const groupName = this.name;
                const card = this.closest('.card');
                if (document.querySelector(`input[name="${groupName}"]:checked`)) {
                    card.classList.remove('border-danger');
                    card.classList.add('border-success');
                } else {
                    card.classList.remove('border-success');
                    card.classList.add('border-danger');
                }
            });
        });
    })();

    // Actualizar el costo de envío y el total dinámicamente
    function updateOrderSummary() {
        const envioEstandarCost = 0;
        const envioUrgenteCost = 10.00;
        const envioDiaHabilCost = 15.00;
        const subtotal = parseFloat('{{ Cart::subtotal() }}'.replace(/,/g, ''));
        const tax = parseFloat('{{ Cart::tax() }}'.replace(/,/g, ''));
        let shippingCost = 0;

        const selectedShipping = document.querySelector('input[name="radio_metodo_envio"]:checked').value;
        const envioElement = document.querySelector('.envio-costo');
        const totalElement = document.getElementById('total-price');

        if (selectedShipping === 'standard') {
            shippingCost = envioEstandarCost;
            envioElement.textContent = 'GRATIS';
            envioElement.classList.add('text-success');
            envioElement.classList.remove('text-dark');
        } else if (selectedShipping === 'urgent') {
            shippingCost = envioUrgenteCost;
            envioElement.textContent = `S/ ${shippingCost.toFixed(2)}`;
            envioElement.classList.remove('text-success');
            envioElement.classList.add('text-dark');
        } else if (selectedShipping === 'next_day') {
            shippingCost = envioDiaHabilCost;
            envioElement.textContent = `S/ ${shippingCost.toFixed(2)}`;
            envioElement.classList.remove('text-success');
            envioElement.classList.add('text-dark');
        }

        const total = subtotal + tax + shippingCost;
        totalElement.textContent = total.toFixed(2);
    }

    // Mostrar/ocultar información de transferencia bancaria
    function toggleTransferInfo() {
        const transferInfo = document.getElementById('transferInfo');
        const transferRadio = document.getElementById('rd_pago_transfer_bancaria');
        if (transferRadio.checked) {
            transferInfo.style.display = 'block';
        } else {
            transferInfo.style.display = 'none';
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        // Inicializar el resumen del pedido al cargar la página
        updateOrderSummary();
        toggleTransferInfo();

        // Event listener para los radios de envío
        document.querySelectorAll('input[name="radio_metodo_envio"]').forEach(radio => {
            radio.addEventListener('change', updateOrderSummary);
        });

        // Event listener para los radios de pago
        document.querySelectorAll('input[name="radio_metodo_pago"]').forEach(radio => {
            radio.addEventListener('change', toggleTransferInfo);
        });

        // Validación del formulario con Bootstrap 5
        const forms = document.querySelectorAll('.needs-validation');
        Array.from(forms).forEach(form => {
            form.addEventListener('submit', event => {
                if (!form.checkValidity()) {
                    event.preventDefault();
                    event.stopPropagation();
                }
                form.classList.add('was-validated');
            }, false);
        });
    });














    // 1. Manejo del envío del formulario con Axios
    $('#saveService').on('submit', function(e) {
        e.preventDefault();

        const form = this;
        if (!form.checkValidity()) {
            e.stopPropagation();
            form.classList.add('was-validated');
            return;
        }

        const metodoPago = $('input[name="radio_metodo_pago"]:checked').val();

        // Si no es pago con tarjeta (crédito/débito), procesar normalmente
        if (metodoPago !== 'credit' && metodoPago !== 'debit') {
            procesarPedidoNormal(form);
            return;
        }

        // Para pagos con tarjeta, usar Culqi
        procesarPagoConCulqi(form);
    });

    // Función para inicializar Culqi
    function inicializarCulqi() {
        // Cargar el SDK de Culqi dinámicamente
        const culqiScript = document.createElement('script');
        culqiScript.src = 'https://checkout.culqi.com/js/v4';
        document.head.appendChild(culqiScript);

        culqiScript.onload = function() {
            // Configurar función global para la respuesta de Culqi
            window.culqi = function() {
                if (Culqi.token) {
                    procesarTokenCulqi(Culqi.token);
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error en el pago',
                        text: Culqi.error.merchant_message || 'Ocurrió un error al procesar la tarjeta',
                        confirmButtonText: 'Entendido'
                    });
                }
            };
        };
    }


    // 1.Función para procesar pago con Culqi
    function procesarPagoConCulqi(form) {
        // Mostrar carga mientras se prepara el formulario
        Swal.fire({
            title: 'Preparando pago seguro',
            html: 'Por favor espere...',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        // Obtener configuración del backend
        axios.post('/web_checkout/generar-formulario-culqi', {
            amount: '{{ Cart::total() * 100 }}',
            email: $('#txt_email').val(),
            metadata: {
                origen: 'web_checkout'
            },
            _token: $('meta[name="csrf-token"]').attr('content')
        }).then(function(response) {

            Swal.close();
            // Configurar Culqi con los datos del backend
            Culqi.publicKey = response.data.publicKey;

            // Configurar opciones adicionales
            Culqi.options({
                lang: "auto",
                modal: true,
                installments: false,
                paymentMethods: {
                    tarjeta: true,
                    yape: true,
                    billetera: true,
                    bancaMovil: true,
                    agente: true,
                    cuotealo: true,
                },
                style: {
                    logo: "{{ URL::asset('template4/assets/images/logo.png') }}",
                    maincolor: "#0d6efd",
                    buttontext: "#ffffff",
                    maintext: "#4A4A4A",
                    desctext: "#4A4A4A"
                },
            });


            Culqi.settings({
                title: 'Tu Tienda',
                currency: response.data.currency,
                description: 'Compra de productos',
                amount: response.data.amount,
                metadata: response.data.metadata
            });


            // Abrir formulario de Culqi
            Culqi.open();
        }).catch(function(error) {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'No se pudo inicializar el método de pago',
                confirmButtonText: 'Entendido'
            });
        });
    }

    // Función para procesar el token de Culqi
    function procesarTokenCulqi(token) {
        // Obtener todos los datos del formulario
        const formData = new FormData(document.getElementById('saveService'));
        const formObject = {};
        formData.forEach((value, key) => formObject[key] = value);
        // Cerrar el modal inmediatamente al recibir el token
        Culqi.close();
        // Mostrar carga
        Swal.fire({
            title: 'Procesando pago',
            html: 'Por favor espere mientras procesamos su pago...',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        // Enviar token al backend para procesar el pago
        axios.post('/web_checkout/procesar-token-culqi', {
            token: token.id,
            email: token.email,
            amount: '{{ Cart::total() * 100 }}',
            form_data: formObject,
            _token: $('meta[name="csrf-token"]').attr('content')
        }).then(function(response) {
            window.location.href = `/web_myAccount/${response.data.result[0]}/${response.data.result[1]}`;
            // Swal.fire({
            //     icon: 'success',
            //     title: 'Pago exitoso',
            //     text: 'Su pago ha sido procesado correctamente',
            //     confirmButtonText: 'Ver pedido'
            // }).then((result) => {
            //     if (result.isConfirmed) {
            //         window.location.href = `/web_myAccount/${response.data.result[0]}/${response.data.result[1]}`;
            //     }
            // });
        }).catch(function(error) {
            Swal.fire({
                icon: 'error',
                title: 'Error en el pago',
                text: error.response?.data?.message || 'Ocurrió un error al procesar el pago',
                confirmButtonText: 'Entendido'
            });
        });
    }

    // Función para procesar pedidos normales (no tarjeta)
    function procesarPedidoNormal(form) {
        let formData = new FormData(form);

        Swal.fire({
            title: 'Procesando pedido',
            html: 'Por favor espere mientras procesamos su pedido...',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        axios.post('/web_checkout/enviar_pago', formData, {
            headers: {
                'Content-Type': 'multipart/form-data'
            }
        }).then(function(response) {
            if (response.data.success == true) {
                Swal.fire({
                    icon: 'success',
                    title: 'Pedido creado',
                    text: 'Su pedido ha sido registrado correctamente',
                    confirmButtonText: 'Ver pedido'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = `/web_myAccount/${response.data.result[0]}/${response.data.result[1]}`;
                    }
                });
            } else {
                Swal.fire(
                    'Error!',
                    response.data.message,
                    'error'
                );
            }
        }).catch(function(error) {
            console.error('FAILURE!!', error);
            Swal.fire('Error de Conexión', 'Hubo un problema al procesar su pedido. Inténtelo de nuevo.', 'error');
        });
    }

    // Inicializar Culqi cuando el DOM esté listo
    document.addEventListener('DOMContentLoaded', function() {
        // Solo inicializar si estamos en la página de checkout
        if (document.getElementById('saveService')) {
            inicializarCulqi();
        }
    });
</script>
@endsection