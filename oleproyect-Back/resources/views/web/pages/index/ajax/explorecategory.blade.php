<div class="container">
    <h2 class="title text-center mb-2">Explorar categorías populares</h2><!-- End .title -->
    <div class="cat-blocks-container">



        <div class="tab-content tab-content-carousel">
            @if(!empty($resultadoCategoria->original['result'] ) && count($resultadoCategoria->original['result'] )>2)
            <!-- LISTA DE MAS VENDIDOS -->
            <div class="tab-pane p-0 fade show active" id="products-featured-tab" role="tabpanel" aria-labelledby="products-featured-link">
                <div class="owl-carousel owl-simple carousel-equal-height carousel-with-shadow {{count($resultadoCategoria->original['result'] )<7?'clsAlinearSliderCenterPopulars':''}}" data-toggle="owl"
                    data-owl-options='{
            "nav": false, 
            "dots": true,
            "loop": false,
            "margin": 20,
            "autoplay": true,
            "autoplayTimeout": 4000, 
            "autoplayHoverPause": true,
            "autoplaySpeed": 800,
            "rewind": true,
            "animateOut": "fadeOut",
            "animateIn": "fadeIn",
          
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
                    "items":6
                },
                "1200": {
                    "items":6,
                    "nav": true
                },
                "1600": {
                    "items":6,
                    "nav": true
                }
            }
        }'>
                    @foreach($resultadoCategoria->original['result'] as $data)
                    <!-- Elimina las clases de columna y asegúrate de que cada slide tenga la misma estructura -->
                    <div class="item">
                        <a href="{{ $data->url_direccion??'javascript:void(0);' }}" class="cat-block">
                            <figure>
                                <span>
                                    <img src="{{ $data->url_imagen }}" alt="{{ $data->nombre_categoria }}" style="width: 100%; height: 180px; object-fit: cover;">
                                </span>
                            </figure>
                            <h3 class="cat-block-title">{{ $data->nombre_categoria }}</h3>
                        </a>
                    </div>
                    @endforeach

                </div>
            </div>
            @endif

        </div>





    </div>
</div>

<div class="mb-2"></div><!-- End .mb-2 -->

<div class="container">
    <div class="row">
        @foreach($resultadoBanner->original['result'] as $banner)
        <div class="{{ $banner->estilo_css }}">
            <div class="banner banner-overlay">
                <a href="{{ $banner->url_direccion??'javascript:void(0);' }}">
                    <img src="{{ $banner->url_imagen }}" alt="{{ $banner->titulo_principal }}">
                </a>

                <div class="banner-content">
                    <h4 class="banner-subtitle text-white"><a href="#">{{ $banner->titulo_principal }}</a></h4><!-- End .banner-subtitle -->
                    <h3 class="banner-title text-white">
                        <a href="{{ $banner->url_direccion??'javascript:void(0);' }}">
                            {!! str_replace("\n", "<br>", e($banner->titulo_secundario)) !!}
                            @if(isset($banner->texto_descuento))
                            <br><span>{{ $banner->texto_descuento }}</span>
                            @endif
                        </a>
                    </h3>
                    @if(isset($banner->precio_desde))
                    <h4 class="banner-subtitle text-white">
                        <label class="text-white">Desde S/ {{ $banner->precio_desde }}</label>
                    </h4>
                    @endif

                    <a href="{{ $banner->url_direccion??'javascript:void(0);' }}" class="banner-link">
                        {{ $banner->texto_boton ?? 'Comprar ahora' }}
                        <i class="icon-long-arrow-right"></i>
                    </a>
                </div><!-- End .banner-content -->
            </div><!-- End .banner -->
        </div><!-- End .col-lg-3 -->
        @endforeach
    </div>
</div>