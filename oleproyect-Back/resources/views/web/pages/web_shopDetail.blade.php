@extends('web.base')
<!-- Contenido en el Head de la pagina -->
@section('head_page')
<!-- extras -->
@vite(['resources/sass/web_shopDetail.scss', 'resources/js/web_shopDetail.js'])
<link rel="stylesheet" href="{{ URL::asset('temp/assets/css/plugins/nouislider/nouislider.css') }}">
<link rel="stylesheet" href="{{ URL::asset('temp/assets/css/shop.css') }}">
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
@endsection

@section('content')
<!-- Start breadcrumb -->
@include('web.partials.breadcrumb')
@php
$footerData = Helpers::footer_();
@endphp
<div class="page-wrapper">

    <main class="main">

        <div class="mb-lg-2"></div>
        <div class="page-content">

            <div class="container_fluid clsEspaciosLateralesContenedor clsMarginTop-2rem">
                <!-- DETALLE SHOP -->
                <div class="product-details-top">
                    <div class="row ">

                        <div class="col-md-5 clsCardSinBordesNiShow">
                            <div class="rounded-gallery-vertical">

                                <!-- Contenedor con botones redondos -->
                                <div id="product-zoom-gallery" class="rounded-thumbs-container">
                                    <!-- Botón arriba (redondo) -->
                                    <button class="round-nav-btn round-nav-up">
                                        <i class="fas fa-chevron-up"></i>
                                    </button>
                                    <!-- Miniaturas -->
                                    <div id="product-zoom-gallery" class="rounded-thumbs-wrapper">
                                        @foreach($obtenerDetalleProducto as $key => $item)
                                        <a class=" " href="#" data-image="../{{$item->url_imagen}}" data-zoom-image="../{{$item->url_imagen}}">
                                            <div class="rounded-thumb">
                                                <img src="../{{$item->url_imagen}}" alt="Miniatura {{ $key + 1 }}" class="rounded-thumb-img @if($key === 0) active-thumb @endif">
                                            </div>
                                        </a>
                                        @endforeach
                                    </div>
                                    <!-- Botón abajo (redondo) -->
                                    <button class="round-nav-btn round-nav-down">
                                        <i class="fas fa-chevron-down"></i>
                                    </button>
                                </div>

                                <!-- IMAGEN PRINCIPAL -->
                                <figure class="product-main-image">
                                    <img id="product-zoom" src="{{ URL::asset($obtenerDetalleProducto[0]->url_imagen) }}" data-zoom-image="{{ URL::asset($obtenerDetalleProducto[0]->url_imagen) }}" alt="product image">
                                    <a href="#" id="btn-product-gallery" class="btn-product-gallery">
                                        <i class="icon-arrows"></i>
                                    </a>
                                </figure>

                            </div>
                        </div>

                        <div class="col-md-4 clsCardSinBordesNiShow_PadingCard clsMarginTop-2rem">
                            <div class="product-details">
                                <h1 class="product-title" id="txtTitulo">{{$obtenerDetalleProducto[0]->titulo}}</h1><!-- End .product-title -->

                                <div class="ratings-container" id="txtEstrellas">
                                    <x-star-rating :rating="$obtenerDetalleProducto[0]->numero_estrellas ?? 0" label="{{ number_format((float)($obtenerDetalleProducto[0]->numero_estrellas ?? 0), 1) }} Vendido por Capre.">
                                        <div class="icon-tooltip">
                                            <i class="fas fa-info-circle"></i>
                                            <span class="tooltip-text">RUC de la empresa: 20609730821 </span>
                                        </div>
                                    </x-star-rating>
                                </div>

                                <!-- Sección de precios mejorada -->
                                <div class="price-container">
                                    @if($obtenerDetalleProducto[0]->precio_old && $obtenerDetalleProducto[0]->precio_old != $obtenerDetalleProducto[0]->precio)
                                    <div class="old-price">
                                        <span class="price-label">Precio anterior:</span>
                                        <span class="price-value">S/ {{ number_format($obtenerDetalleProducto[0]->precio_old, 2) }}</span>
                                    </div>

                                    @if($obtenerDetalleProducto[0]->precio_yape != null)
                                    <div class="" style="display:flex;">
                                        <span class="price-label">Precio con Yape: </span>
                                        <div style="display:flex;">
                                            <span class="price-value">S/ {{ $obtenerDetalleProducto[0]->precio_yape }}</span>
                                            <img src="{{URL::asset('/imagenes/logo-yape.jpg') }}" alt="Pague con Yape" style="width: auto;height: 2.5rem" />
                                        </div>
                                    </div>
                                    @endif

                                    <div class="current-price">
                                        <span class="price-label">Precio especial:</span>
                                        <span class="price-value" id="txtPrecio">S/ {{ number_format(floatval(str_replace(',', '', $obtenerDetalleProducto[0]->precio)), 2) }}</span>

                                        @if($obtenerDetalleProducto[0]->precio_old > $obtenerDetalleProducto[0]->precio)
                                        <span class="discount-badge">
                                            {{ number_format((1 - $obtenerDetalleProducto[0]->precio/$obtenerDetalleProducto[0]->precio_old) * 100, 0) }}% OFF
                                        </span>
                                        @endif
                                    </div>
                                    @else
                                    <div class="current-price">
                                        S/ <span class="price-value" id="txtPrecio">{{ number_format(floatval(str_replace(',', '', $obtenerDetalleProducto[0]->precio)), 2) }}</span>
                                    </div>

                                    @endif
                                </div>


                                <div class="product-content" id="txtDescripcion">
                                    <p> {!! (count($obtenerDetalleProducto)!=0?str_replace("\n", "",$obtenerDetalleProducto[0]->descripcion):'')!!} </p>
                                </div>

                                @if(count($listaImagen)>0)
                                <div class="product-ref-code">
                                    <span>REF:</span>
                                    <strong>
                                        <span id="txtCodigo">{{ $obtenerDetalleProducto[0]->codigo_producto }}</span>
                                    </strong>
                                </div>
                                <!-- Galería de imágenes -->
                                <div class="compact-image-gallery">

                                    <div class="compact-image-item">
                                        <a href="javascript:void(0)"
                                            isPrecio="{{$obtenerDetalleProducto[0]->precio}}"
                                            isCodigoProducto="{{ $obtenerDetalleProducto[0]->codigo_producto }}"
                                            isDescripcion="{{ $obtenerDetalleProducto[0]->descripcion }}"
                                            isTitulo="{{ $obtenerDetalleProducto[0]->titulo }}"
                                            isCantidadEstrellas="{{ $obtenerDetalleProducto[0]->numero_estrellas }}"
                                            class="btnImagenPrecio">
                                            <input type="radio" id="compact-thumb-999" name="product-thumbnail" class="compact-radio">
                                            <label for="compact-thumb-999" class="compact-thumb-label">
                                                <img src="{{URL::asset($obtenerDetalleProducto[0]->url_imagen)}}" alt="Variación" class="compact-thumb-img">
                                            </label>
                                        </a>
                                    </div>

                                    @foreach(array_slice($listaImagen, 0, 6) as $key => $item)
                                    <div class="compact-image-item">
                                        <a href="javascript:void(0)"
                                            isPrecio="{{$item->img_precio}}"
                                            isCodigoProducto="{{$item->img_codigo_producto}}"
                                            isDescripcion="{{$item->img_descripcion}}"
                                            isTitulo="{{ $item->img_titulo }}"
                                            class="btnImagenPrecio"
                                            isCantidadEstrellas="{{ $item->img_numero_estrellas }}">

                                            <input type="radio" id="compact-thumb-{{$key}}" name="product-thumbnail" class="compact-radio">
                                            <label for="compact-thumb-{{$key}}" class="compact-thumb-label">
                                                <img src="{{URL::asset($item->img_url_imagen)}}" alt="Variación {{$key+1}}" class="compact-thumb-img">
                                            </label>
                                        </a>
                                    </div>
                                    @endforeach

                                </div>
                                @endif

                                <form id="formAgragarProducto">
                                    @csrf
                                    <div class="details-filter-row details-row-size">
                                        <input type="hidden" name="codigo_producto" id="codigo_producto" value="{{$obtenerDetalleProducto[0]->codigo_producto}}" />
                                        <!-- Contador de cantidad -->
                                        <div class="quantity-selector">
                                            <input type="number" id="txt_cantidad" name="txt_cantidad" value="1" min="1" max="1000" class="quantity-input">
                                        </div>
                                    </div>
                                    <!-- Botones principales con iconos y efectos -->
                                    <div class="action-buttons mt-4">
                                        <div class="cart_colo-product-actions-container">
                                            <button class="cart_colo-btn cart_colo-btn-primary" name="add" id="addToCart">
                                                <i class="fas fa-shopping-cart"></i>
                                                Añadir al Carrito
                                            </button>
                                            <button class="cart_colo-btn cart_colo-btn-secondary clsCestaAlinearIcon" onclick="window.location.href='/web_shopDetail_lista'">
                                                <svg xmlns="http://www.w3.org/2000/svg" height="24" data-name="Layer 1" viewBox="0 0 24 24" id="shopping-basket">
                                                    <path fill="#6563FF" d="M14,18a1,1,0,0,0,1-1V15a1,1,0,0,0-2,0v2A1,1,0,0,0,14,18Zm-4,0a1,1,0,0,0,1-1V15a1,1,0,0,0-2,0v2A1,1,0,0,0,10,18ZM19,6H17.62L15.89,2.55a1,1,0,1,0-1.78.9L15.38,6H8.62L9.89,3.45a1,1,0,0,0-1.78-.9L6.38,6H5a3,3,0,0,0-.92,5.84l.74,7.46a3,3,0,0,0,3,2.7h8.38a3,3,0,0,0,3-2.7l.74-7.46A3,3,0,0,0,19,6ZM17.19,19.1a1,1,0,0,1-1,.9H7.81a1,1,0,0,1-1-.9L6.1,12H17.9ZM19,10H5A1,1,0,0,1,5,8H19a1,1,0,0,1,0,2Z"></path>
                                                </svg>
                                                Cesta
                                                <span class="tooltip">Lista de productos seleccionados</span>
                                            </button>
                                        </div>
                                        <button class="wishlist-btn" style="padding: 7px 30px !important;border-radius: 2rem;">
                                            <i class="fas fa-heart"></i>
                                            Favorito
                                            <span class="tooltip">Guardar para después</span>
                                        </button>
                                    </div>
                                    <a href="javascript:void(0)" class="quick-buy-btn clsComprarRapido" style="padding: 8px 0px !important;"> <i class="fas fa-bolt"></i> Compra Rápida</a>

                                </form>

                                <div class="product-details-footer">
                                    <div class="product-cat">
                                        <span>Forma parte de nuestras redes sociales: </span>
                                    </div>

                                    <!-- Redes sociales con más estilo -->
                                    <div class="social-section">
                                        <p>Síguenos para más ofertas:</p>
                                        <div class="social-icons">
                                            <a href="{{ $footerData[0]->red_social_youtobe }}" class="social-icon facebook" target="_blank"><i class="fab fa-facebook-f" style="font-size: 17px;"></i></a>
                                            <a href="{{ $footerData[0]->red_social_facebook }}" class="social-icon instagram" target="_blank"><i class="fab fa-youtube" style="font-size: 17px;"></i></a>
                                            <a href="#" class="social-icon whatsapp" target="_blank"><i class="fab fa-whatsapp" style="font-size: 17px;"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- jorge -->
                        <div class="col-md-3 sider clsMarginTop-2rem">
                            <div class="shipping-card">
                                <!-- Devolución gratis -->
                                <div class="return-section">
                                    <div class="return-icon">
                                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2">
                                            <path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8" />
                                            <path d="M3 3v5h5" />
                                        </svg>
                                    </div>
                                    <div class="return-content">
                                        <h3>Devolución gratis</h3>
                                        <p>Tienes 30 días desde que lo recibes.</p>
                                        <a href="/web_devoluciones" target="_blank" class="learn-more">Saber más</a>
                                    </div>
                                </div>

                                <div class="return-section">
                                    <div class="return-icon">
                                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2">
                                            <path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8" />
                                            <path d="M3 3v5h5" />
                                        </svg>
                                    </div>
                                    <div class="return-content">
                                        <p>Tienes 90 días de garantía de fábrica.</p>
                                        <a href="/web_garantia" target="_blank" class="learn-more">Saber más</a>
                                    </div>
                                </div>

                                <!-- Envío a domicilio -->
                                <div class="costoEnvio"></div>
                                <!-- Recoge Shalom -->
                                <div class="lugarEnvio"></div>

                                <div class="location-selector">
                                    <form id="formCalcularEnvio" method="POST" enctype="multipart/form-data" class="needs-validation">

                                        @csrf
                                        <!-- Departamento -->
                                        <div class="mb-2 mt-2">
                                            <select class="form-select select2" id="txt_listar_departamentos" required>
                                                @foreach($listaDepartamentos as $department)
                                                <option value="{{ $department->address_departamento }}" {{ $department->address_departamento == 'Lima Metropolitana' ? 'selected' : '' }}>
                                                    {{ $department->address_departamento }}
                                                </option>
                                                @endforeach
                                            </select>
                                            <div class="invalid-feedback">Por favor seleccione un departamento</div>
                                        </div>
                                        <input type="hidden" name="txt_peso_kilogramo" value="{{$obtenerDetalleProducto[0]->peso_kilogramo}}">
                                        <input type="hidden" name="txt_paqueta_medidas" value="{{$obtenerDetalleProducto[0]->paqueta_medidas}}">
                                        <input type="hidden" name="txt_paquete_dimencion" value="{{$obtenerDetalleProducto[0]->paquete_dimencion}}">


                                        <!-- Distrito -->
                                        <div class="mb-2">
                                            <select class="form-select" id="txt_listar_distritos" disabled>
                                                <option value="" selected disabled>Seleccione ... </option>
                                            </select>
                                        </div>

                                        <button type="submit" class="btn btn-primary w-100" id="calculateBtn" style="border-radius: 10px;">
                                            <span class="spinner-border spinner-border-sm d-none" role="status"></span>
                                            Calcular Costo de Envío
                                        </button>
                                        <!-- Envío gratis -->
                                        <div class="free-shipping mt-2">
                                            <div class="free-shipping-icon">
                                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                                                    <circle cx="12" cy="12" r="10" fill="#0066CC" />
                                                    <path d="M8 12l2 2 4-4" stroke="white" stroke-width="2"
                                                        fill="none" />
                                                </svg>
                                            </div>
                                            <div class="free-shipping-text">
                                                <strong>Envío gratis</strong> en compras a partir de S/199
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                    </div><!-- End .col-md-6 -->
                </div><!-- End .row -->
            </div>

            <!-- FICHA TECNICA -->
            @if(count($obtenerFichaTecnica)>0 && ($obtenerFichaTecnica[0]->titulo!="" || $obtenerFichaTecnica[1]->titulo!=""))
            <div class="product-details-tab  clsShopCardProductos clsMarginTop-2rem">
                <ul class="nav nav-pills justify-content-center" role="tablist">


                    @if($obtenerFichaTecnica[0]->orden ==1 && $obtenerFichaTecnica[0]->titulo!="")
                    <li class="nav-item">
                        <a class="nav-link active" id="product-info-link" data-toggle="tab"
                            href="#fichaTecnica{{$obtenerFichaTecnica[0]->orden }}" role="tab" aria-controls="product-info-tab"
                            aria-selected="false">{{$obtenerFichaTecnica[0]->titulo }}</a>
                    </li>
                    @endif

                    @if($obtenerFichaTecnica[1]->orden ==2 && $obtenerFichaTecnica[1]->titulo!="")
                    <li class="nav-item">
                        <a class="nav-link {{$obtenerFichaTecnica[0]->titulo!='' ? '' : 'active'}}" id="product-info-link" data-toggle="tab"
                            href="#fichaTecnica{{$obtenerFichaTecnica[1]->orden }}" role="tab" aria-controls="product-info-tab"
                            aria-selected="false">{{$obtenerFichaTecnica[1]->titulo }}</a>
                    </li>
                    @endif


                </ul>
                <div class="tab-content">

                    @if($obtenerFichaTecnica[0]->orden == 1 && $obtenerFichaTecnica[0]->titulo != "")
                    <div class="tab-pane fade show active" id="fichaTecnica{{$obtenerFichaTecnica[0]->orden }}"
                        role="tabpanel" aria-labelledby="product-desc-link">
                        <div class="product-desc-content">
                            {!! (count($obtenerFichaTecnica) != 0 ? str_replace("\n", "", $obtenerFichaTecnica[0]->descripcion) : '') !!}
                        </div>
                    </div>
                    @endif

                    @if($obtenerFichaTecnica[1]->orden == 2 && $obtenerFichaTecnica[1]->titulo != "")
                    <div class="tab-pane fade {{$obtenerFichaTecnica[0]->titulo!='' ? '' : 'show active'}}" id="fichaTecnica{{$obtenerFichaTecnica[1]->orden }}" role="tabpanel" aria-labelledby="product-desc-link">
                        <div class="product-desc-content">
                            <div class="containerx">
                                <div class="section">
                                    <div class="section-title">Especificaciones</div>
                                    <table class="specs-table">
                                        @php

                                        $caracteristicasArray = json_decode($obtenerFichaTecnica[1]->nuevo_caracteristicas, true);


                                        if (json_last_error() === JSON_ERROR_NONE && is_array($caracteristicasArray)) {
                                        foreach ($caracteristicasArray as $caracteristica) {
                                        echo '<tr>';
                                            echo '<td>' . htmlspecialchars($caracteristica['nombre'] ?? '') . '</td>';
                                            echo '<td>' . htmlspecialchars($caracteristica['descripcion'] ?? '') . '</td>';
                                            echo '</tr>';
                                        }
                                        } else {

                                        echo '<tr>
                                            <td colspan="2">No hay características disponibles</td>
                                        </tr>';
                                        }
                                        @endphp
                                    </table>
                                </div>

                                <div class="section additional-info">
                                    <div class="section-title">{{$obtenerFichaTecnica[1]->nuevo_titulo}}</div>
                                    <p>{{$obtenerFichaTecnica[1]->nuevo_descripcion}}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif

                </div>
            </div>
            @endif

            <!-- TAMBIEN TE PUEDE INTERESAR -->
            <div class="heading heading-center  mt-3">
                <h2 class="title">También te puede interesar</h2><!-- End .title -->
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
                                                "items":5
                                            },
                                            "1600": {
                                                "items":5,
                                                "nav": true
                                            }
                                        }
                                    }'>
                            @foreach($listProductosQuePuedenIteresarte as $data)
                            <div class="product product-11 text-left clscardProductos">
                                <figure class="product-media" style="margin-bottom: 2rem;">

                                    <div style="display: flex;justify-content: space-around;">
                                        @if($data->precio_yape != null)
                                        <h3 class="product-price" style="font-size: 12px;"> S/ {{ $data->precio_yape }}<img src="{{URL::asset('/imagenes/logo-yape.jpg') }}" alt="Pague con Yape" style="width: auto;height: 2.5rem" /> </h3>
                                        @endif

                                        @if($data->corte_tiempo_promocion != null)
                                        <div class="delivery-badge">
                                            @if(\App\Helpers\Helper::corteTiempoPromocion($data->id_producto) == 'Llega hoy')
                                            <p class="clsLlegaHoy" style="font-size: 12px !important;"><i class="fas fa-bolt"></i> Llega hoy</p>
                                            @else
                                            <p class="clsLlegaManana" style="font-size: 12px !important;"><i class="fas fa-clock"></i> Llega mañana</p>
                                            @endif
                                        </div>
                                        @endif
                                    </div>

                                    <a href="{{url('/web_shopDetail')}}/{{$data->id_producto}}">
                                        <img src="{{ URL::asset($data->url_imagen) }}" alt="Product image" class="product-image" style="height: 19rem;object-fit: contain;">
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
                                    <h6 class="product-title_"><a href="{{url('/web_shopDetail')}}/{{$data->id_producto}}">{{ Str::limit($data->titulo, 30) }}</a> </h6>
                                    <h3 class="product-price"> S/ {{ $data->precio }}</h3>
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

        </div>
</div>
</main>

<!-- Modal detalle mejorado -->
<div class="modal fade" id="idOpenModalDetalle" tabindex="-1" role="dialog" aria-labelledby="modalDetalleLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <!-- Encabezado con estilo mejorado -->
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title text-white" id="modalDetalleLabel">
                    <i class="fas fa-check-circle mr-2"></i>
                    @lang('SHOPDETAILS.TITULO.MODAL.AGREGADO')
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <!-- Cuerpo del modal reorganizado -->
            <div class="modal-body p-4">
                <div class="row align-items-center">
                    <!-- Columna de imagen con sombra y borde -->
                    <div class="col-md-4 text-center mb-4 mb-md-0">
                        <img src="" id="idDescripcion_Imagen" class="img-fluid rounded shadow-sm border" alt="Producto" style="max-height: 200px;">
                    </div>

                    <!-- Columna de información del producto -->
                    <div class="col-md-8">
                        <div class="product-info-card p-3  rounded">
                            <h6 class="font-weight-bold text-uppercase ">
                                <i class="fas fa-info-circle text-primary mr-2"></i>
                                Detalles del Producto
                            </h6>
                            <ul class="list-unstyled">
                                <li class="d-flex justify-content-between">
                                    <span class="text-muted mr-1">Nombre: </span>
                                    <span class="font-weight-bold clsDescripcion_Nombre">0</span>
                                </li>
                                <li class="d-flex justify-content-between">
                                    <span class="text-muted">Precio unitario:</span>
                                    <span class="font-weight-bold">S/ <span class="clsDescripcion_Precio">0</span></span>
                                </li>
                                <li class="d-flex justify-content-between">
                                    <span class="text-muted">Cantidad:</span>
                                    <span class="badge badge-pill clsDescripcion_CountCart" style="padding-top: 9px;">0</span>
                                </li>
                                <li class=" d-flex justify-content-between">
                                    <span class="text-muted">Subtotal:</span>
                                    <span class="font-weight-bold text-success">S/ <span class="clsDescripcion_SubTotal">0</span></span>
                                </li>
                            </ul>
                        </div>

                        <!-- Resumen del carrito -->
                        <div class="cart-summary-card p-3 rounded bg-light">
                            <h6 class="font-weight-bold text-uppercase ">
                                <i class="fas fa-shopping-cart text-primary mr-2"></i>
                                Resumen del Carrito
                            </h6>
                            <ul class="list-unstyled">
                                <li class="d-flex justify-content-between">
                                    <span class="text-muted">Artículos en carrito:</span>
                                    <span class="badge badge-pill clsDetalle_CountCart" style="padding-top: 8px;">0</span>
                                </li>
                                <li class="d-flex justify-content-between">
                                    <span class="text-muted">IGV (18%):</span>
                                    <span class="clsDescripcion_Igv">S/ 0.00</span>
                                </li>
                                <li class="pt-2 border-top d-flex justify-content-between">
                                    <span class="font-weight-bold">Total a pagar:</span>
                                    <span class="font-weight-bold text-success"><span class="clsDetalle_Total">0</span></span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pie de modal con botones mejorados -->
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-dismiss="modal">
                    <i class="fas fa-arrow-left mr-2"></i> Continuar comprando
                </button>
                <a href="/web_shopDetail_lista" class="btn btn-primary rounded-pill px-4">
                    <i class="fas fa-credit-card mr-2"></i> Finalizar Compra
                </a>
            </div>
        </div>
    </div>
</div>
</div>

@endsection
<!-- COOKIES AND POLICE: FOOTER -->
@section('footer_page')
<script src="{{ URL::asset('temp/assets/js/bootstrap-input-spinner.js') }}"></script>
<script src="{{ URL::asset('temp/assets/js/jquery.elevateZoom.min.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

@if(Session::has('messageDetalleProducto'))
<script>
    toastr.success("<?php echo Session::get('messageDetalleProducto'); ?>");
</script>
@endif
@endsection