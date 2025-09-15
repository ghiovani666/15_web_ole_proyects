@extends('web.base')
<!-- Contenido en el Head de la pagina -->
@section('head_page')
<!-- extras -->
@vite(['resources/sass/web_contact.scss', 'resources/js/web_contact.js'])
@endsection
<!-- COOKIES AND POLICE : HEADER-->
@cookieconsentscripts
<!-- Contenido en el Body -->
@section('content')
<!-- Start breadcrumb -->
@include('web.partials.breadcrumb')

@php
$footerData = Helpers::footer_();
@endphp

<section class="contact-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-12">
                <div class="row">
                    <!-- Columna de información de contacto -->
                    <div class="col-lg-5 contact-info-col">
                        <div class="contact-card">
                            <h4 class="section-title">Información de Contacto</h4>

                            <div class="mb-5">
                                <h5 class="mb-3">La oficina</h5>
                                <ul class="contact-list">
                                    <li>
                                        <i class="fas fa-map-marker-alt"></i>
                                        <span>{{ $footerData[0]->contacto_direccion }}</span>
                                    </li>
                                    <li>
                                        <i class="fas fa-phone-alt"></i>
                                        <a href="tel:{{ $footerData[0]->contacto_telefono }}">{{ $footerData[0]->contacto_telefono }}</a>
                                    </li>
                                    <li>
                                        <i class="fas fa-envelope"></i>
                                        <a href="mailto:{{ $footerData[0]->contacto_email }}">{{ $footerData[0]->contacto_email }}</a>
                                    </li>
                                </ul>
                            </div>

                            <div>
                                <h5 class="mb-3">Horarios de Atención</h5>
                                <ul class="contact-list contact-time">
                                    <li>
                                        <i class="fas fa-clock"></i>
                                        <span>{!! (count($footerData)!=0?str_replace("\n", "<br />", $footerData[0]->nuestros_horarios):'')!!}</span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Columna del formulario -->
                    <div class="col-lg-7">
                        <div class="contact-form-wrapper">
                            <h4 class="section-title">¿Tienes alguna pregunta?</h4>
                            <p class="mb-4">Complete el siguiente formulario y nos pondremos en contacto con usted a la brevedad.</p>

                            @if(session('success'))
                            <div class="alert-success">
                                <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                            </div>
                            @endif

                            @if($errors->any())
                            <div class="alert-error">
                                <i class="fas fa-exclamation-circle me-2"></i>
                                <strong>Por favor, corrige los siguientes errores:</strong>
                                <ul class="mt-2 mb-0">
                                    @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                            @endif

                            <form action="{{ route('contact.submit') }}" method="POST" id="contactForm">
                                @csrf
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="txt_nombre" class="form-label">Nombre completo *</label>
                                            <input type="text" class="form-control" id="txt_nombre" name="txt_nombre" placeholder="Tu nombre completo" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="txt_email" class="form-label">Correo electrónico *</label>
                                            <input type="email" class="form-control" id="txt_email" name="txt_email" placeholder="ejemplo@correo.com" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="txt_telefono" class="form-label">Teléfono *</label>
                                            <input type="tel" class="form-control" id="txt_telefono" name="txt_telefono" placeholder="+34 123 456 789" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="txt_asunto" class="form-label">Asunto *</label>
                                            <input type="text" class="form-control" id="txt_asunto" name="txt_asunto" placeholder="Motivo de tu consulta" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <label for="txt_mensaje" class="form-label">Mensaje *</label>
                                    <textarea class="form-control" id="txt_mensaje" name="txt_mensaje" rows="5" placeholder="Escribe tu mensaje aquí..." required></textarea>
                                </div>

                                <div class="d-grid">
                                    <button type="submit" class="btn btn-primary-custom text-white">
                                        <i class="fas fa-paper-plane me-2"></i> Enviar mensaje
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>
@endsection
<!-- COOKIES AND POLICE: FOOTER -->
@cookieconsentview
@section('footer_page')
@if(session('success'))
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Desplazarse suavemente hacia el formulario después del envío exitoso
        document.getElementById('contactForm').scrollIntoView({
            behavior: 'smooth',
            block: 'start'
        });
    });
</script>
@endif
@endsection