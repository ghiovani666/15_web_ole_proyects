<!-- Cabecera de página con imagen de fondo -->
@php
$sliderData = Helpers::slider_();
@endphp
<div class="page-header text-center" style="background-image: url('{{ URL::asset($sliderData[0]->url_imagen) }}' );">
    <div class="container">
        <h1 class="page-title">
            @if(request()->is('web_about'))
            {{ __('Nosotros') }}
            <span>{{ __('¿Quiénes somos?') }}</span>
            @elseif(request()->is('web_gallery'))
            {{ __('Galería') }}
            <span>{{ __('Gama de productos') }}</span>
            @elseif(request()->is('web_contact'))
            {{ __('Contactenos') }}
            <span>{{ __('Altención al cliente') }}</span>
            @elseif(request()->is('web_checkout/index'))
            {{ __('Proceso de compra') }}
            <span>{{ __('Pague seguro sin preocupaciones') }}</span>
            @endif
        </h1>
    </div>
</div>
<nav aria-label="breadcrumb" class="breadcrumb-nav">
    <div class="container">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/">Inicio</a></li>
            @if(request()->is('web_about'))
            <li class="breadcrumb-item active"><a href="/web_about">{{ __('Nosotros') }}</a> </li>
            @elseif(request()->is('web_gallery'))
            <li class="breadcrumb-item active"><a href="/web_gallery">{{ __('Galería') }}</a> </li>
            @elseif(request()->is('web_contact'))
            <li class="breadcrumb-item active"><a href="/web_contact">{{ __('Contáctenos') }}</a> </li>
            @elseif(request()->is('web_checkout/index'))
            <!-- <li class="breadcrumb-item active"><a href="javascript:void(0);">{{ __('Detalle producto') }}</a> </li> -->
            @if(session('id_producto_temp'))
            <li class="breadcrumb-item active" aria-current="page"><a href="/web_shopDetail_lista">{{ __('Lista de productos') }}</a></li>
            @endif
            <li class="breadcrumb-item active"><a href="/web_checkout/index">{{ __('Comprando') }}</a> </li>

            @elseif(request()->is('web_shopDetail/*'))
            <li class="breadcrumb-item active"><a href="javascript:void(0);">{{ __('Detalle producto') }}</a> </li>
            @if(session('id_producto_temp'))
            <li class="breadcrumb-item active" aria-current="page"><a href="/web_shopDetail_lista">{{ __('Lista de productos') }}</a></li>
            @endif
            @elseif(request()->is('web_shopDetail_lista'))
            <li class="breadcrumb-item active"><a href="web_shopDetail/{{ session('id_producto_temp') }}">{{ __('Detalle producto') }}</a> </li>
            <li class="breadcrumb-item active"><a href="javascript:void(0);">{{ __('Lista de productos') }}</a> </li>
            @endif
        </ol>
    </div>
</nav>