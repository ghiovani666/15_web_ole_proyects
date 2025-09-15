@extends('web.base')

<!-- Contenido en el Head de la pagina -->
@section('head_page')

<!-- extras here!!-->
<!--====== Vendor Css ======-->
<link rel="stylesheet" href="{{ URL::asset('template3/css/vendor.css') }}">
<!--====== Utility-Spacing ======-->
<link rel="stylesheet" href="{{ URL::asset('template3/css/utility.css') }}">
<!--====== App ======-->
<link rel="stylesheet" href="{{ URL::asset('template3/css/app.css') }}">
<link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick.min.css'>

<!--====== web_shopDetail ======-->
<link rel="stylesheet" href="{{ URL::asset('assets/css/web_shopDetail/web_shopDetail.css') }}">

<style></style>
@endsection

<!-- Contenido en el Body -->
@section('content')
<div class="container">

    <div class="product-details-top">
        <div class="row">

            <!--====== Section 1 ======-->
            <div class="u-s-p-t-90">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-5">

                            <!--====== Product Breadcrumb ======-->
                            <div class="pd-breadcrumb u-s-m-b-30">
                                <ul class="pd-breadcrumb__list">
                                    <li class="has-separator">

                                        <a href="index.hml">Home</a>
                                    </li>
                                    <li class="has-separator">

                                        <a href="shop-side-version-2.html">Electronics</a>
                                    </li>
                                    <li class="has-separator">

                                        <a href="shop-side-version-2.html">DSLR Cameras</a>
                                    </li>
                                    <li class="is-marked">

                                        <a href="shop-side-version-2.html">Nikon Cameras</a>
                                    </li>
                                </ul>
                            </div>
                            <!--====== End - Product Breadcrumb ======-->

                            <!-- User this HTML for Slider -->
                            <section class="banner-section">
                                <div class="banner-slider ">
                                    <div class="slider slider-nav" id="pd-o-thumbnail">
                                        @foreach($obtenerProducto as $item)
                                        <div class="thumbnail-image">
                                            <div class="thumbImg ">
                                                <img src="../{{$item->url_imagen}}" alt="slider-img">
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>

                                    <div class="slider slider-for slider-fouc" id="pd-o-initiate">
                                        @foreach($obtenerProducto as $item)
                                        <div class="slider-banner-image pd-o-img-wrap" style="margin-left: 10px;"
                                            data-src="../{{$item->url_imagen}}">
                                            <img src="../{{$item->url_imagen}}" alt="Car-Image"
                                                data-zoom-image="../{{$item->url_imagen}}">
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                            </section>
                            <!-- End User this HTML for Slider -->

                        </div>
                        <div class="col-lg-7" style="width: 120rem;">

                            <!--====== Product Right Side Details ======-->
                            <div class="pd-detail">
                                <div>

                                    <span class="pd-detail__name">{{$obtenerProducto[0]->titulo}}</span>
                                </div>
                                <div>
                                    <div class="pd-detail__inline">

                                        <span class="pd-detail__price">S/ <span
                                                id="txtPrecio">{{$obtenerProducto[0]->precio}}</span></span>

                                        <span class="pd-detail__discount">(76% OFF)</span><del
                                            class="pd-detail__del">$28.97</del>
                                    </div>
                                </div>
                                <div class="u-s-m-b-15">
                                    <div class="pd-detail__rating gl-rating-style"><i class="fas fa-star"></i><i
                                            class="fas fa-star"></i><i class="fas fa-star"></i><i
                                            class="fas fa-star"></i><i class="fas fa-star-half-alt"></i>

                                        <span class="pd-detail__review u-s-m-l-4">

                                            <a data-click-scroll="#view-review">23 Reviews</a></span>
                                    </div>
                                </div>
                                <div class="u-s-m-b-15">
                                    <div class="pd-detail__inline">

                                        <span class="pd-detail__stock">200 in stock</span>

                                        <span class="pd-detail__left">Only 2 left</span>
                                    </div>
                                </div>
                                <div class="u-s-m-b-15">

                                    <span class="pd-detail__preview-desc">{!!
                                        (count($obtenerProducto)!=0?str_replace("\n", "<br />",
                                        $obtenerProducto[0]->descripcion):'')!!}</span>
                                </div>
                                <div class="u-s-m-b-15">
                                    <div class="pd-detail__inline">

                                        <span class="pd-detail__click-wrap"><i class="far fa-heart u-s-m-r-6"></i>

                                            <a href="signin.html">Guardar Deseo</a>

                                            <span class="pd-detail__click-count">(222)</span></span>
                                    </div>
                                </div>
                                <div class="u-s-m-b-15">
                                    <div class="pd-detail__inline">

                                        <span class="pd-detail__click-wrap"><i class="far fa-envelope u-s-m-r-6"></i>

                                            <a href="signin.html">Email me When the price drops</a>

                                            <span class="pd-detail__click-count">(20)</span></span>
                                    </div>
                                </div>
                                <div class="u-s-m-b-15">
                                    <ul class="pd-social-list">
                                        @foreach($obtenerProducto as $key => $item)
                                        <li>
                                            <span>{{$item->img_titulo}}</span>
                                            <a class="s-fb--color-hover btnImagenPrecio stock-images"
                                                href="javascript:void(0)" isPrecio="{{$item->img_precio}}">
                                                <input id="test{{$key}}" name="CheckProducto" class="CheckProducto"
                                                    type="radio" />
                                                <label for="test{{$key}}" class="clsCheckImg">
                                                    <img class="u-img-fluid clsImagenDetails-Tum-Detalle image"
                                                        src="../{{$item->url_imagen}}" alt="">
                                                </label>
                                            </a>
                                            <span id="">S/ {{$item->img_precio}}</span>
                                        </li>
                                        @endforeach
                                    </ul>
                                </div>
                                <div class="u-s-m-b-15">
                                    <ul class="pd-social-list">
                                        <li><a class="s-fb--color-hover" href="#"><i class="fab fa-facebook-f"></i></a>
                                        </li>
                                        <li><a class="s-tw--color-hover" href="#"><i class="fab fa-twitter"></i></a>
                                        </li>
                                        <li><a class="s-insta--color-hover" href="#"><i
                                                    class="fab fa-instagram"></i></a></li>
                                        <li><a class="s-wa--color-hover" href="#"><i class="fab fa-whatsapp"></i></a>
                                        </li>
                                        <li><a class="s-gplus--color-hover" href="#"><i
                                                    class="fab fa-google-plus-g"></i></a></li>
                                    </ul>
                                </div>
                                <div class="u-s-m-b-15">
                                    <form id="idAgragarProducto">
                                        <input type="hidden" name="id_producto" id="id_producto"
                                            value="{{$obtenerProducto[0]->id_producto}}" />

                                        <div class="pd-detail-inline-2">
                                            <div class="u-s-m-b-15">

                                                <!--====== Input Counter ======-->
                                                <div class="input-counter">
                                                    <span class="input-counter__minus fas fa-minus"></span>
                                                    <input class="input-counter__text input-counter--text-primary-style"
                                                        type="text" id="txt_cantidad" name="txt_cantidad" value="1"
                                                        data-min="1" data-max="1000" required>
                                                    <span class="input-counter__plus fas fa-plus"></span>
                                                </div>
                                                <!--====== End - Input Counter ======-->
                                            </div>
                                            <div class="u-s-m-b-15">
                                                <button class="btn btn--e-brand-b-2" id="addToCart">Añadir
                                                    Carrito</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                                <div class="u-s-m-b-15">

                                    <span class="pd-detail__label u-s-m-b-8">Política de productos:</span>
                                    <ul class="pd-detail__policy-list">
                                        <li><i class="fas fa-check-circle u-s-m-r-8"></i>

                                            <span>Protección del comprador.</span>
                                        </li>
                                        <li><i class="fas fa-check-circle u-s-m-r-8"></i>

                                            <span>Reembolso completo si no recibe su pedido.</span>
                                        </li>
                                        <li><i class="fas fa-check-circle u-s-m-r-8"></i>

                                            <span>Se aceptan devoluciones si el producto no es como se describe.</span>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <!--====== End - Product Right Side Details ======-->


                        </div>
                    </div>
                </div>
            </div>


        </div><!-- End .row -->
    </div>

    <div class="product-details-tab">
        <ul class="nav nav-pills justify-content-center" role="tablist">
            @foreach($obtenerFichaTecnica as $keys_ => $item_)
            <li class="nav-item">
                <a class="nav-link {{$item_->orden ==1 ? 'active':'' }}" id="product-info-link" data-toggle="tab"
                    href="#fichaTecnica{{$item_->orden }}" role="tab" aria-controls="product-info-tab"
                    aria-selected="false">{{$item_->titulo }}</a>
            </li>
            @endforeach
        </ul>
        <div class="tab-content">
            @foreach($obtenerFichaTecnica as $keys_ => $item_)
            <div class="tab-pane fade {{$item_->orden ==1 ? 'show active':'' }}" id="fichaTecnica{{$item_->orden }}"
                role="tabpanel" aria-labelledby="product-desc-link">
                <div class="product-desc-content">
                    {!! (count($obtenerFichaTecnica)!=0?str_replace("\n", "<br />", $item_->descripcion):'')!!}
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <h2 class="title text-center mb-4">También te puede interesar</h2><!-- End .title text-center -->

    <div class="owl-carousel owl-simple carousel-equal-height carousel-with-shadow" data-toggle="owl" data-owl-options='{
            "nav": false, 
            "dots": true,
            "margin": 20,
            "loop": false,
            "responsive": {
                "0": {
                    "items":1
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
                    "nav": true,
                    "dots": false
                }
            }
        }'>

        @foreach($listProductIndex as $data)
        <div class="product product-7 text-center">
            <figure class="product-media">
                <span class="product-label label-new">New</span>
                <a href="{{url('/web_shopDetail')}}/{{$data->id_producto}}" class="clsMenuLista">
                    <img src="../{{ $data->url_imagen }}" alt="Product image" class="product-image">
                </a>
                <div class="product-action">
                    <a href="#" class="btn-product btn-cart"><span class="clsBotonAgregarCarrito">Agregar
                            Carrito</span></a>
                </div>
            </figure>

            <div class="product-body">
                <div class="product-cat">
                    <a href="#">{{ $data->titulo }}</a>
                </div>
                <h3 class="product-title"><a href="/web_shopDetail" class="clsMenuLista">{{ $data->descripcion }}</a>
                </h3>
                <div class="product-price"> S/ {{ $data->precio }}</div>
            </div>
        </div>
        @endforeach
    </div>


    <!-- Modal detalle -->
    <div class="modal fade" id="idOpenModalDetalle" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLongTitle">Producto agregado exitosamente a su carrito de
                        compras</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="container row">
                        <div class="col-md-4">
                            <img src="../{{$obtenerProducto[0]->url_imagen}}" class="clsImagenDetalleModal"
                                alt="slider-img">
                        </div>
                        <div class="col-md-4 ml-auto">

                            <span class="pd-detail__label u-s-m-b-8">Descripción</span>
                            <ul class="pd-detail__policy-list">
                                <li>

                                    <p>TRIHEPAT X 100 ML</p>
                                    <p>PrecioS/ 71.10</p>
                                    <p>Cantidad: 1</p>
                                </li>
                            </ul>

                        </div>
                        <div class="col-md-4 ml-auto">
                            <span class="pd-detail__label u-s-m-b-8">Detalle</span>
                            <ul class="pd-detail__policy-list">
                                <li>
                                    <p>Hay 1 artículos en su carrito.</p>
                                    <p>Total productos S/ 71.10</p>
                                    <p>Impuestos incluidos S/ 10.85</p>
                                    <p>Total: S/ 71.10 (incluye impuestos)</p>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Continuar comprando</button>
                    <button type="button" class="btn btn-primary">Finalizar compra</button>
                </div>
            </div>
        </div>
    </div>


</div>

@endsection

@section('footer_page')

<!--====== Vendor Js ======-->
<script src="{{ URL::asset('template3/js/vendor.js') }}"></script>
<!--====== jQuery Shopnav plugin ======-->
<script src="{{ URL::asset('template3/js/jquery.shopnav.js') }}"></script>
<!--====== App ======-->
<script src="{{ URL::asset('template3/js/app.js') }}"></script>
<script src='https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick.min.js'></script>

<!--====== web_shopDetail ======-->
<script src="{{ URL::asset('assets/css/web_shopDetail/web_shopDetail.js') }}"></script>

<script></script>

@if(Session::has('messageDetalleProducto'))
<script>
toastr.success("<?php echo Session::get('messageDetalleProducto'); ?>");
</script>
@endif

@endsection