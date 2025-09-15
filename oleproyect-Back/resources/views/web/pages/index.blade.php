@extends('web.base')
<!-- Contenido en el Head de la pagina -->
@section('head_page')
<!-- extras -->
    @vite(['resources/sass/index.scss'])
@php
$footerData = Helpers::footer_();
@endphp
<!-- INDEX -->
<link rel="stylesheet" href="{{ URL::asset('temp/assets/vendor/line-awesome/line-awesome/line-awesome/css/line-awesome.min.css') }}">
<link rel="stylesheet" href="{{ URL::asset('temp/assets/css/plugins/jquery.countdown.css') }}">
<link rel="stylesheet" href="{{ URL::asset('temp/assets/css/skins/skin-demo-2.css') }}">

<link rel="stylesheet" href="{{ URL::asset('temp/assets/css/demos/demo-13.css') }}">
<link rel="stylesheet" href="{{ URL::asset('temp/assets/css/demos/demo-2.css') }}">

@endsection
<!-- COOKIES AND POLICE : HEADER-->

@section('content')
<div class="page-wrapper">
    <main class="main">

        <div class="intro-slider-container">
            <div class="owl-carousel owl-simple owl-light owl-nav-inside" data-toggle="owl" data-owl-options='{"loop": true,
            "margin": 10,
            "nav": true,
            "autoplay": true,
            "autoplayTimeout": 3000,
            "autoplayHoverPause": true}'>
                <div class="intro-slide" style="background-image: url('{{ $sliderData[0]->url_imagen }}');background-position: top;">
                    <div class="container intro-content clsColorSliderTitulos">
                        <h1 class="intro-title ">{!! (count($sliderData)!=0?str_replace("\n", "<br />", $sliderData[0]->titulo):'')!!}</h1>
                        <h3 class="intro-subtitle ">{!! (count($sliderData)!=0?str_replace("\n", "<br />", $sliderData[0]->descripcion):'')!!}</h3>
                        <a href="https://wa.me/{{str_replace(' ','',trim($footerData[0]->contacto_telefono))}}?text=Bienvenidos a Capre, ¿Necesito asesoramiento o consultar?" target="_blank" class="btn btn-primary">
                        <span>¡Comprar Ahora!</span>
                            <i class="icon-long-arrow-right"></i>
                        </a>
                    </div>
                </div>

                <div class="intro-slide" style="background-image: url('{{ $sliderData[1]->url_imagen }}');background-position: top;">
                    <div class="container intro-content clsColorSliderTitulos">
                        <h1 class="intro-title">{!! (count($sliderData)!=0?str_replace("\n", "<br />", $sliderData[1]->titulo):'')!!}</h1>
                        <h3 class="intro-subtitle">{!! (count($sliderData)!=0?str_replace("\n", "<br />", $sliderData[1]->descripcion):'')!!}</h3>
                        <a href="https://wa.me/{{str_replace(' ','',trim($footerData[0]->contacto_telefono))}}?text=Bienvenidos a Capre, ¿Necesito asesoramiento o consultar?" target="_blank" class="btn btn-primary">
                            <span>¡Comprar Ahora!</span>
                            <i class="icon-long-arrow-right"></i>
                        </a>
                    </div>
                </div>

                <div class="intro-slide" style="background-image: url('{{ $sliderData[2]->url_imagen }}');background-position: top;">
                    <div class="container intro-content clsColorSliderTitulos">
                        <h1 class="intro-title">{!! (count($sliderData)!=0?str_replace("\n", "<br />", $sliderData[2]->titulo):'')!!}</h1>
                        <h3 class="intro-subtitle">{!! (count($sliderData)!=0?str_replace("\n", "<br />", $sliderData[2]->descripcion):'')!!}</h3>
                        <a href="https://wa.me/{{str_replace(' ','',trim($footerData[0]->contacto_telefono))}}?text=Bienvenidos a Capre, ¿Necesito asesoramiento o consultar?" target="_blank" class="btn btn-primary">
                            <span>¡Comprar Ahora!</span>
                            <i class="icon-long-arrow-right"></i>
                        </a>
                    </div><!-- End .container intro-content -->
                </div><!-- End .intro-slide -->
            </div><!-- End .owl-carousel owl-simple -->

            <span class="slider-loader text-white"></span><!-- End .slider-loader -->
        </div><!-- End .intro-slider-container -->

        @include('web.pages.index.ajax.detallesoporte')
        <div class="mb-3 mb-lg-5"></div><!-- End .mb-3 mb-lg-5 -->
        @include('web.pages.index.ajax.explorecategory')

        <div class="mb-3"></div><!-- End .mb-6 -->

        <!--LISTADO DE CATEGORIA -->
        <div class="heading heading-center mb-3">
            <h2 class="title">Nuestros Productos </h2><!-- End .title -->
            <p class="mb-2">Lo más vendidos de la mejor calidad</p>
        </div><!-- End .heading -->
        <!--LISTADO DE PRODUCTOS POR CATEGORIA -->
        <div class="container-fluid">
            <div class="tab-content tab-content-carousel">

                <div class="tab-pane p-0 fade show active clsBotoneNextBack" id="products-featured-tab" role="tabpanel" aria-labelledby="products-featured-link">
                    <div class="owl-carousel owl-simple carousel-equal-height carousel-with-shadow" data-toggle="owl"
                        data-owl-options='{
                            "nav": true, 
                            "dots": true,
                            "margin": 20,
                            "loop":false,
                           "responsive": {
                                "0": {
                                    "items":2
                                },
                                "480": {
                                    "items":2
                                },
                                "768": {
                                    "items":3
                                },
                                "992": {
                                    "items":4
                                },
                                "1200": {
                                    "items":5
                                },
                                "1600": {
                                    "items":5,
                                    "nav": true
                                }
                            }
                        }'>
                        @foreach($listProductIndex as $data)
                        <div class="product product-11 text-left clscardProductos">
                            <figure class="product-media">
                                <div style="display: flex;justify-content: space-around;">
                                    @if($data->precio_yape != null)
                                    <h3 class="product-price" style="font-size: 14px;"> S/ {{ $data->precio_yape }}<img src="{{URL::asset('/imagenes/logo-yape.jpg') }}" alt="Pague con Yape" style="width: auto;height: 2.5rem" /> </h3>
                                    @endif

                                    @if($data->corte_tiempo_promocion != null)
                                    <div class="delivery-badge">
                                        @if(\App\Helpers\Helper::corteTiempoPromocion($data->id_producto) == 'Llega hoy')
                                        <p class="clsLlegaHoy"><i class="fas fa-bolt"></i> Llega hoy</p>
                                        @else
                                        <p class="clsLlegaManana"><i class="fas fa-clock"></i> Llega mañana</p>
                                        @endif
                                    </div>
                                    @endif
                                </div>

                                <a href="{{url('/web_shopDetail')}}/{{$data->id_producto}}">
                                    <img src="{{URL::asset($data->url_imagen) }}" alt="Product image" class="product-image" style="height: 20rem;object-fit: contain;">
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
                            <div class="ratings-container clsAlinearEstrellas">
                                <x-star-rating :rating="$data->numero_estrellas ?? 0" label="{{ number_format((float)($data->numero_estrellas ?? 0), 1) }}" />
                            </div>
                            <div class="product-body">
                                <h6 class="product-title_"><a href="{{url('/web_shopDetail')}}/{{$data->id_producto}}">{{ $data->titulo }} </a> </h6>


                                <h3 class="product-price" style="margin-top: 1rem;"> S/ {{ $data->precio }}</h3>

                            </div>
                            <div class="clsBorderBoton">
                                <a href="{{url('/web_shopDetail')}}/{{$data->id_producto}}" class="btn-product btn-cart"><span class="clsColorWhite">Añadir carrito</span></a>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

            </div>
        </div>
       

        <div class="mb-5"></div>

        <!-- MAS VENDIDOS -->
        <div class="container-fluid">
            <div class="heading heading-left mb-3">
                <h2 class="title clsDecoration">En Oferta</h2><!-- End .title -->
            </div><!-- End .heading -->


            <div class="bg-light deal-container mb-5">
                <div class="container">
                    @if($oferta && $oferta->is_active)
                    <div class="row bg-white">
                        <div class="col-lg-9">
                            <div class="deal">
                                

                                @if($oferta->producto && $oferta->producto->url_imagen)
                                <div class="deal-image">
                                    <div class="banner banner-overlay banner-overlay-light text-center  d-lg-block">
                                        <div>
                                            <img src="{{ asset($oferta->producto->url_imagen) }}" alt="{{ $oferta->producto->nombre }}" class="clsContainCoverImagen">
                                        </div>

                                        <div class="banner-content banner-content-top banner-content-center" style="display: contents;">
                                            <h4>¡Super promoción!</h4>
                                            <h3 class="banner-title"></h3>
                                            <a href="/web_shopDetail/{{ $oferta->id_producto }}" class="btn btn-outline-gray banner-link" style="border-color: #3a7cff;">Más Información<i class="icon-long-arrow-right"></i></a>
                                        </div>
                                    </div>
                                </div>
                                @else
                                <div class="deal-image">
                                    <div class="banner banner-overlay banner-overlay-light text-center d-lg-block">
                                        <div>
                                            <img src="{{ asset('imagenes/propotipos/oferta_01.jpg') }}" alt="Nice Banner" class="clsContainCoverImagen">
                                        </div>

                                        <div class="banner-content banner-content-top banner-content-center" style="display: contents;">
                                            <h4 class="banner-subtitle" style="background: white;padding: 5px;">¡Super promoción!</h4>
                                            <h3 class="banner-title"></h3>
                                            <a href="javascript:void(0);" class="btn btn-outline-gray banner-link" style="border-color: #3a7cff;">Más Información<i class="icon-long-arrow-right"></i></a>
                                        </div>
                                    </div>
                                </div>
                                @endif


                                <div class="deal-content">
                                    <h4>Cantidad limitada</h4>
                                    <h2>Oferta del día <br> {{ $oferta->nombre_oferta }}</h2>
                                    <div class="product-price">
                                        <span class="old-price" style="margin-bottom:unset;text-decoration: line-through;">S/ {{ number_format($oferta->precio_original, 2) }} <label style="margin:unset;margin-right: 1rem;">Ahora </label> </span>
                                        <span class="new-price"> S/ {{ number_format($oferta->precio_oferta, 2) }}</span>
                                    </div>
                                    <a href="/web_shopDetail/{{ $oferta->id_producto }}" class="btn btn-primary mb-3" style="border-color: #3a7cff;">
                                        <span>Comprar Ahora</span><i class="icon-long-arrow-right"></i>
                                    </a>
                                    <div class="text-center">
                                        <div class="countdown-timer p-3 rounded">
                                            <h5>Termina en:</h5>
                                            <div id="countdown" class="display-4 d-flex justify-content-center align-items-center">
                                                <div class="countdown-item-wrapper">
                                                    <div class="countdown-item">
                                                        <span id="countdown-hours">09</span>
                                                        <span class="countdown-label">hrs</span>
                                                    </div>
                                                    <div class="countdown-separator">:</div>
                                                </div>
                                                <div class="countdown-item-wrapper">
                                                    <div class="countdown-item">
                                                        <span id="countdown-minutes">59</span>
                                                        <span class="countdown-label">mins</span>
                                                    </div>
                                                    <div class="countdown-separator">:</div>
                                                </div>
                                                <div class="countdown-item-wrapper">
                                                    <div class="countdown-item">
                                                        <span id="countdown-seconds">47</span>
                                                        <span class="countdown-label">secs</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>


                        @if($segunda_oferta->segundo_producto && $segunda_oferta->segundo_producto->url_imagen)
                        <div class="col-lg-3">
                            <div class="banner banner-overlay banner-overlay-light text-center   d-lg-block">
                                <div style="margin-top: 15rem;">
                                    <img src="{{ asset($segunda_oferta->segundo_producto->url_imagen) }}" alt="Banner" class="clsContainCoverImagen">
                                </div>

                                <div class="banner-content banner-content-top banner-content-center">
                                    <h4 class="banner-subtitle">¡Oferta de la semana!</h4>
                                    <h3>{{ $segunda_oferta->segundo_nombre_oferta }}</h3>
                                    <div class="banner-text text-primary" style="background: white;padding: 6px;">S/ {{ $segunda_oferta->segundo_precio_oferta }} </div>
                                </div>
                            </div>
                        </div>
                        @else
                        <div class="col-lg-3">
                            <div class="banner banner-overlay banner-overlay-light text-center d-lg-block">
                                <div style="margin-top: 15rem;">
                                    <img src="{{ asset('imagenes/propotipos/oferta_02.jpg') }}" alt="Banner" class="clsContainCoverImagen">
                                </div>

                                <div class="banner-content banner-content-top banner-content-center">
                                  <h4 class="banner-subtitle">¡Oferta de la semana!</h4>
                                    <h3>Ninguno</h3>
                                    <div class="banner-text text-primary" style="background: white;padding: 6px;">S/ 0.00 </div>
                                </div>
                            </div>
                        </div>

                        @endif
                    </div>
                    @else
                    <div class="alert alert-info">No hay ofertas disponibles en este momento. Vuelve pronto.</div>
                    @endif
                </div>
            </div>

            <div class="heading heading-left mb-3">
                <h2 class="title clsDecoration">Más vendido</h2>
            </div>

            @if(!empty($masVendido) && count($masVendido)>2)
            <!-- LISTA DE MAS VENDIDOS -->
            <div class="tab-pane p-0 fade show active" id="products-featured-tab" role="tabpanel" aria-labelledby="products-featured-link">
                <div class="owl-carousel owl-simple carousel-equal-height carousel-with-shadow" data-toggle="owl"
                    data-owl-options='{
                                                "nav": false, 
                                                "dots": true,
                                                "margin": 20,
                                                "loop": false,
                                                "responsive": {
                                                    "0": {
                                                        "items":2
                                                    },
                                                    "480": {
                                                        "items":2
                                                    },
                                                    "768": {
                                                        "items":3
                                                    },
                                                    "992": {
                                                        "items":4
                                                    },
                                                    "1200": {
                                                        "items":4,
                                                            "nav": true
                                                    },
                                                    "1600": {
                                                        "items":4,
                                                        "nav": true
                                                    }
                                                }
                                            }'>

                    @foreach($masVendido as $data)
                    <div class="col-12 col-md-3 col-lg-12 col-xl-3col">
                        <div class="product product-11 text-left clscardProductos_MasVendidos product-card">
                            <div class="">
                                <div class="card-header">
                                    <a href="{{url('/web_shopDetail')}}/{{$data->id_producto}}">
                                        <img src="{{ $data->url_imagen }}" alt="Producto" class="product-image_" />
                                    </a>
                                    <div class="card-info_">
                                        <h2 class="product-title_">{{ $data->titulo }}</h2>
                                        @if($data->corte_tiempo_promocion != null)
                                        <div class="delivery-badge">
                                            @if(\App\Helpers\Helper::corteTiempoPromocion($data->id_producto) == 'Llega hoy')
                                            <p class="clsLlegaHoy"><i class="fas fa-bolt"></i> Llega hoy</p>
                                            @else
                                            <p class="clsLlegaManana"><i class="fas fa-clock"></i> Llega mañana</p>
                                            @endif
                                        </div>
                                        @endif
                                    </div>
                                </div>
                                <p class="price_">S/ {{ $data->precio }}</p>
                                <div class="ratings-container clsAlinearEstrellas">
                                    <x-star-rating :rating="$data->numero_estrellas ?? 0" label="{{ number_format((float)($data->numero_estrellas ?? 0), 1) }}" />
                                </div>
                                <p class="shipping_ mt-1">@lang('HOME.DESCRIPCION.MASVENDIDOS')</p>
                                <div class="clsBorderBoton mt-2">
                                    <a href="{{url('/web_shopDetail')}}/{{$data->id_producto}}" class="btn-product btn-cart"><span class="clsColorWhite">Añadir carrito</span></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach

                </div>
            </div>
            @endif
            
        </div>

        @include('web.pages.index.ajax.suscribanse')

    </main>

    @endsection
    <!-- COOKIES AND POLICE: FOOTER -->

    @section('footer_page')
    <script>

    </script>
    <script type="text/javascript" src="{{ URL::asset('assets/js/index/index.js') }}"></script>
    @if(session('success'))
    <script>
        toastr.success("{{ session('success') }}");
    </script>
    @endif

    @if(session('messagePrimeroDebeIniciarSesion'))
    <script>
        toastr.info("{{ session('messagePrimeroDebeIniciarSesion') }}");
    </script>
    @endif

    <script src="{{ URL::asset('temp/assets/js/jquery.plugin.min.js') }}"></script>
    <script src="{{ URL::asset('temp/assets/js/jquery.countdown.min.js') }}"></script>
    <!-- Main JS File -->
    <script src="{{ URL::asset('temp/assets/js/demos/demo-2.js') }}"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            @if($oferta && $oferta -> is_active)
            startCountdown('{{ $oferta->end_time->format("Y-m-d H:i:s") }}');
            @endif
           function startCountdown(t){const e=document.getElementById("countdown-hours"),n=document.getElementById("countdown-minutes"),o=document.getElementById("countdown-seconds"),d=new Date(t).getTime();function r(){const t=(new Date).getTime(),r=d-t;if(r<=0)return e.textContent="00",n.textContent="00",void(o.textContent="00");const a=Math.floor(r%864e5/36e5),c=Math.floor(r%36e5/6e4),u=Math.floor(r%6e4/1e3);e.textContent=a.toString().padStart(2,"0"),n.textContent=c.toString().padStart(2,"0"),o.textContent=u.toString().padStart(2,"0")}r(),setInterval(r,1e3)}
        });
    </script>
    @endsection