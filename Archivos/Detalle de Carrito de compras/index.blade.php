@extends('web.base')

<!-- Contenido en el Head de la pagina -->
@section('head_page')
<!-- extras -->
<link rel="stylesheet" href="{{ URL::asset('template2/assets/css/style.css') }}">
<style>
    .product-details-tab .nav.nav-pills .nav-link:hover,
    .product-details-tab .nav.nav-pills .nav-link:focus {
        color: #ffffff !important; 
        border-bottom-color: #c96 !important; 
    }
    .product-action-vertical {
    display: flex;
    flex-direction: column;
    position: absolute;
    right: 1rem !important; 
    top: 2rem;
    background-color: transparent;
    z-index: 10;
    visibility: unset !important; 
     opacity: unset !important; 
    transition: all .35s ease;
    transform: translateX(-15px);
}
.btn-product-icon {
    color: #ffffff;
    background-color: #c96;
}

</style>
@endsection

<!-- Contenido en el Body -->
@section('content')

    <!-- Start Slider -->
    <div id="slides-shop" class="cover-slides">
        <ul class="slides-container">
            <li class="text-center">
                <img src="{{ $sliderData[0]->url_imagen }}" alt="">
                <div class="container">
                    <div class="row">
                        <div class="col-md-12">
                            <h1 class="m-b-20"><strong>{!! (count($sliderData)!=0?str_replace("\n", "<br />", $sliderData[0]->titulo):'')!!}</strong></h1>
                            <p class="m-b-40">{!! (count($sliderData)!=0?str_replace("\n", "<br />", $sliderData[0]->descripcion):'')!!}</p>
                            <p><a class="btn hvr-hover" href="#">¡Comprar Ahora!</a></p>
                        </div>
                    </div>
                </div>
            </li>
            <li class="text-center">
                <img src="{{ $sliderData[1]->url_imagen }}" alt="">
                <div class="container">
                    <div class="row">
                        <div class="col-md-12">
                            <h1 class="m-b-20"><strong>{!! (count($sliderData)!=0?str_replace("\n", "<br />", $sliderData[1]->titulo):'')!!}</strong></h1>
                            <p class="m-b-40">{!! (count($sliderData)!=0?str_replace("\n", "<br />", $sliderData[1]->descripcion):'')!!}</p>
                            <p><a class="btn hvr-hover" href="#">¡Comprar Ahora!</a></p>
                        </div>
                    </div>
                </div>
            </li>
            <li class="text-center">
                <img src="{{ $sliderData[2]->url_imagen }}" alt="">
                <div class="container">
                    <div class="row">
                        <div class="col-md-12">
                            <h1 class="m-b-20"><strong>{!! (count($sliderData)!=0?str_replace("\n", "<br />", $sliderData[2]->titulo):'')!!}</strong></h1>
                            <p class="m-b-40">{!! (count($sliderData)!=0?str_replace("\n", "<br />", $sliderData[2]->descripcion):'')!!}</p>
                            <p><a class="btn hvr-hover" href="#">¡Comprar Ahora!</a></p>
                        </div>
                    </div>
                </div>
            </li>
        </ul>
        <div class="slides-navigation">
            <a href="#" class="next"><i class="fa fa-angle-right" aria-hidden="true"></i></a>
            <a href="#" class="prev"><i class="fa fa-angle-left" aria-hidden="true"></i></a>
        </div>
    </div>
    <!-- End Slider -->

	<div class="container">
        <div class="bg-light deal-container pt-2">
            <div class="container">

                <div class="heading text-center mb-4">
                    <h2 class="title">Lo más Vendido</h2>
                    <p class="title-desc">Todos nuestros productos son de garantía</p><!-- End .title-desc -->
                </div>

                <div class="row">
                    <div class="col-lg-6 deal-col">
                        <div class="deal" style="background-image: url({{$masVendido[0]->url_imagen}});">
                            <div class="deal-top">
                                <h2> {!! (count($masVendido)!=0?str_replace("\n", "<br />", $masVendido[0]->titulo):'')!!}</h2>
                                <h4> {!! (count($masVendido)!=0?str_replace("\n", "<br />", $masVendido[0]->descripcion):'')!!}</h4>
                            </div><!-- End .deal-top -->

                            <div class="deal-content">
                                <h3 class="product-title"><a href="/web_shopDetail" class="clsMenuLista">Medicamentos a la entrega de tu casa</a></h3><!-- End .product-title -->

                                <div class="product-price">
                                    <span class="new-price">S/ {{$masVendido[0]->precio}}</span> 
                                </div>

                            </div><!-- End .deal-content -->

                            <div class="deal-bottom">
                                <div class="deal-countdown" data-until="+10h"></div><!-- End .deal-countdown -->
                            </div><!-- End .deal-bottom -->
                        </div><!-- End .deal -->
                    </div><!-- End .col-lg-6 -->
                    <div class="col-lg-6">
                        <div class="products">
                            <div class="row">
                                <div class="col-6">
                                    <div class="product">
                                        <figure class="product-media">
                                            <span class="product-label label-circle label-top">Top</span>
                                            <span class="product-label label-circle label-sale">Sale</span>
                                            <a href="/web_shopDetail" class="clsMenuLista">
                                                <img src="{{$masVendido[1]->url_imagen}}" alt="Product image" class="product-image">
                                            </a>

                                            <div class="product-action">
                                        <a href="#" class="btn-product btn-cart" title="Agregar Carrito"><span class="clsBotonAgregarCarrito">Agregar Carrito</span></a>
                                    </div><!-- End .product-action -->

                                        </figure><!-- End .product-media -->

                                        <div class="product-body">
                                            <div class="product-cat">
                                                <a href="#">{!! (count($masVendido)!=0?str_replace("\n", "<br />", $masVendido[1]->titulo):'')!!}</a>
                                            </div><!-- End .product-cat -->
                                            <h3 class="product-title">
                                                <a href="/web_shopDetail" class="clsMenuLista">
                                                    {!! (count($masVendido)!=0?str_replace("\n", "<br />", $masVendido[1]->descripcion):'')!!}
                                                </a>
                                            </h3>
                                            <div class="product-price">
                                                <span class="new-price">S/ {{$masVendido[1]->precio}}</span>
                                            </div>
                                        </div>
                                    </div><!-- End .product -->
                                </div><!-- End .col-sm-6 -->
                                
                                <div class="col-6">
                                    <div class="product">
                                        <figure class="product-media">
                                            <span class="product-label label-circle label-sale">Sale</span>
                                            <a href="/web_shopDetail" class="clsMenuLista">
                                                <img src="{{$masVendido[2]->url_imagen}}" alt="Product image" class="product-image">
                                            </a>

                                            <div class="product-action">
                                                <a href="#" class="btn-product btn-cart" title="Agregar Carrito"><span class="clsBotonAgregarCarrito">Agregar Carrito</span></a>
                                            </div>
                                        </figure>

                                        <div class="product-body">
                                            <div class="product-cat">
                                                <a href="#">{!! (count($masVendido)!=0?str_replace("\n", "<br />", $masVendido[2]->titulo):'')!!}</a>
                                            </div><!-- End .product-cat -->
                                            <h3 class="product-title">
                                                <a href="/web_shopDetail" class="clsMenuLista">
                                                    {!! (count($masVendido)!=0?str_replace("\n", "<br />", $masVendido[2]->descripcion):'')!!}
                                                </a>
                                            </h3>
                                            <div class="product-price">
                                                <span class="new-price">S/ {{$masVendido[2]->precio}}</span>
                                            </div>
                                        </div>

                                    </div><!-- End .product -->
                                </div><!-- End .col-sm-6 -->
                            </div><!-- End .row -->
                        </div><!-- End .products -->
                    </div><!-- End .col-lg-6 -->
                </div><!-- End .row -->

                <div class="more-container text-center mt-3 mb-0">
                    <a href="#" class="btn btn-outline-dark-2 btn-round btn-more"><span>Ver Más</span><i class="icon-long-arrow-right"></i></a>
                </div><!-- End .more-container -->
            </div><!-- End .container -->
        </div><!-- End .deal-container -->
	</div>
 
    <!-- Start Products  -->
    <div class="container">
        <div class="container new-arrivals">

            <div class="heading heading-center mb-3">
                <h2 class="title">Nuestros Productos </h2><!-- End .title -->

                <ul class="nav nav-pills justify-content-center" role="tablist">
                    <li class="nav-item">
                      Lo más vendidos de la mejor calidad
                    </li>
                     
                </ul>
            </div><!-- End .heading -->

            <div class="row">

                @foreach($listProductIndex as $data)
                    <div class="col-xl-5col col-lg-3 col-md-4 col-6">
                        <div class="product demo21 mb-8">
                            <figure class="product-media" style="    background: white;">
                                <a href="{{url('/web_shopDetail')}}/{{$data->id_producto}}" class="clsMenuLista">
                                    <img src="{{ $data->url_imagen }}" alt="Product image" class="product-image">
                                </a>
                                <!-- <div class="product-action-vertical">
                                    <a href="javascript:void(0)" class="btn-product-icon btn-wishlist btn-expandable clsActionAdd" isIdProducto="{{$data->id_producto}}" ><span>Agregar Deseo</span></a>
                                </div> -->
                                <div class="idActualizarDivFavorito{{$data->id_producto}}">
                                    <div class="clsBotonhomeAddCart d-flex flex-row">
                                        <a href="{{url('/web_shopDetail')}}/{{$data->id_producto}}" class="btn-product btn-cart" title="Agregar Carrito" style="padding: 10px 0px 10px 0px;"><span class="">Agregar Carrito</span></a>
                                        @if(Auth::user()->id == $data->id_usuario )
                                            <a href="javascript:void(0)" type="button" class="clsBotonAgragarFavorito clsActionDelete" isIdFavorito="{{$data->id_favorito}}" isIdProducto="{{$data->id_producto}}"><i class="mdi mdi-cards-heart"></i></a>
                                        @else
                                            <a href="javascript:void(0)" type="button" class="clsBotonAgragarFavorito clsActionAdd" isIdFavorito="{{$data->id_favorito}}" isIdProducto="{{$data->id_producto}}" isNombreUser="{{ (Auth::check()?ucwords(Auth::user()->name).' '.ucwords(Auth::user()->apellido):'')  }}"><i class="mdi mdi-cards-heart-outline"></i></a>
                                        @endif
                                    </div>
                                </div>
                            </figure>

                            <div class="product-body text-center">
                                <div class="product-cat">
                                    <a href="#">{{ $data->titulo }}</a>
                                </div>
                                <!-- <h3 class="product-title"><a href="{{url('/web_shopDetail')}}/{{$data->id_producto}}" class="clsMenuLista">{{ $data->descripcion }}</a></h3> -->
                                <div class="product-price">
                                    <span class="cur-price">S/ {{ $data->precio }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach

            </div>

            <div class="text-center">
                <a href="/web_gallery" class="btn btn-viewMore">
                    <span>Ver más productos</span>
                    <i class="icon-long-arrow-right"></i>
                </a>
            </div>

        </div><!-- End .container -->
    </div>
<!-- End Products  -->
    
    <div class="container service mt-4">
        <div class="col-sm-6 col-lg-3 col-noPadding">
            <div class="icon-box icon-box-side">
                <span class="icon-box-icon text-dark">
                    <i class="icon-truck"></i>
                </span>

                <div class="icon-box-content">
                    <h3 class="icon-box-title">Pago y Entrega</h3><!-- End .icon-box-title -->
                    <p>Envío gratuito para pedidos superiores a $50</p>
                </div><!-- End .icon-box-content -->
            </div><!-- End .icon-box -->
        </div><!-- End .col-sm-6 col-lg-4 -->
        
        <div class="col-sm-6 col-lg-3">
            <div class="icon-box icon-box-side">
                <span class="icon-box-icon text-dark">
                    <i class="icon-rotate-left"></i>
                </span>

                <div class="icon-box-content">
                    <h3 class="icon-box-title">Devolución y reembolso</h3><!-- End .icon-box-title -->
                    <p>Garantía de devolución del 100% del dinero gratis</p>
                </div><!-- End .icon-box-content -->
            </div><!-- End .icon-box -->
        </div><!-- End .col-sm-6 col-lg-4 -->

        <div class="col-sm-6 col-lg-3">
            <div class="icon-box icon-box-side">
                <span class="icon-box-icon text-dark">
                    <i class="icon-life-ring"></i>
                </span>

                <div class="icon-box-content">
                    <h3 class="icon-box-title">Soporte de calidad</h3><!-- End .icon-box-title -->
                    <p>Retroalimentación siempre en línea 24/7</p>
                </div><!-- End .icon-box-content -->
            </div><!-- End .icon-box -->
        </div><!-- End .col-sm-6 col-lg-4 -->

        <div class="col-sm-6 col-lg-3">
            <div class="icon-box icon-box-side">
                <span class="icon-box-icon text-dark">
                    <i class="icon-envelope"></i>
                </span>

                <div class="icon-box-content">
                    <h3 class="icon-box-title">Contacto</h3><!-- End .icon-box-title -->
                    <p>10% de descuento suscribiéndote a nuestra cuenta</p>
                </div><!-- End .icon-box-content -->
            </div><!-- End .icon-box -->
        </div><!-- End .col-sm-6 col-lg-4 -->
    </div>

@endsection

@section('footer_page')
<!--====== web index ======-->
<script type="text/javascript" src="{{ URL::asset('assets/js/index/index.js') }}"></script>
<script></script>
<style type="text/css"></style>
@endsection