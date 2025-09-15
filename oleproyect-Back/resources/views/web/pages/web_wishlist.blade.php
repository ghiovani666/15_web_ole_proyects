@extends('web.base')

<!-- Contenido en el Head de la pagina -->
@section('head_page')
<!-- extras here!!-->

@endsection
<!-- COOKIES AND POLICE : HEADER-->
@cookieconsentscripts
<!-- Contenido en el Body -->
@section('content')

<!-- Start All Title Box -->
@include('web.partials.breadcrumb')

<div class="row">
    @if(!empty($listProductIndex) && is_iterable($listProductIndex))
    @foreach($listProductIndex as $data)
    <div class="col-6 col-md-4 col-lg-4 col-xl-3">
        <div class="product product-11 text-left clscardProductos">
            <figure class="product-media">
                <a href="{{url('/web_shopDetail')}}/{{$data->id_producto}}">
                    <img src="{{ URL::asset($data->url_imagen) }}" alt="Product image" class="product-image">
                </a>

                <div class="product-action-vertical">

                    @if(Auth::check() && Auth::user()->id == $data->id_usuario )
                    <div id="idActualizarDivFavoritoDiv{{$data->id_producto}}"></div>
                    <a href="javascript:void(0)" id="idActualizarDivFavorito{{$data->id_producto}}" type="button" class="clsBotonAgragarFavorito clsActionDelete" onclick="clsActionDelete('{{$data->id_producto}}','{{$data->id_favorito}}')"><i class="fa-solid fa-check"></i></a>
                    @else
                    <div id="idActualizarDivFavoritoDiv{{$data->id_producto}}"></div>
                    <a href="javascript:void(0)" id="idActualizarDivFavorito{{$data->id_producto}}" type="button" class="clsBotonAgragarFavorito clsActionAdd" onclick="clsActionAdd('{{$data->id_producto}}')"><i class="fa-regular fa-heart"></i></a>
                    @endif

                </div>
            </figure>

            <div class="product-body">
                <h6 class="product-title_"><a href="{{url('/web_shopDetail')}}/{{$data->id_producto}}">{{ Str::limit($data->titulo, 30) }}</a> </h6>
                <h3 class="product-price"> S/ {{ $data->precio }}</h3>
            </div>

            <div class="clsBorderBoton">
                <a href="{{url('/web_shopDetail')}}/{{$data->id_producto}}" class="btn-product btn-cart"><span class="clsColorWhite">Añadir carrito</span></a>
            </div>
        </div>
    </div>
    @endforeach
    @else
    <h5>No hay productos en la lista de deseos</h5>
    @endif
</div>
@endsection
<!-- COOKIES AND POLICE: FOOTER -->
@cookieconsentview
@section('footer_page')

<!--====== web index ======-->
<script type="text/javascript" src="{{ URL::asset('assets/js/index/index.js') }}"></script>

<script>
</script>
@endsection