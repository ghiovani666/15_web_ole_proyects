<div class="products mb-3">
    <div class="row">
        @foreach($productos as $data)
        <div class="product product-list">
            <div class="row">
                <div class="col-6 col-lg-3">
                    <figure class="product-media">
                        <a href="{{url('/web_shopDetail')}}/{{$data->id_producto}}">
                            <img src="{{ URL::asset($data->url_imagen) }}" alt="Product image" class="product-image" style="height: 20rem !important;object-fit: contain;">
                        </a>
                    </figure>
                </div>

                <div class="col-6 col-lg-3 order-lg-last">
                    <div class="product-list-action">
                        <div class="clsBotonhomeAddCart d-flex flex-row">
                            <div class="">
                                <a href="{{url('/web_shopDetail')}}/{{$data->id_producto}}" class="btn btn-primary mr-2" style="border-radius: 2rem;"><span class="clsColorWhite"><i class="mdi mdi-cart-plus fs-16"></i>Añadir carrito</span></a>
                            </div>
                            @if(Auth::check() && Auth::user()->id == $data->id_usuario )
                            <div id="idActualizarDivFavoritoDiv{{$data->id_producto}}"></div>
                            <a href="javascript:void(0)" id="idActualizarDivFavorito{{$data->id_producto}}" type="button" class="clsBotonAgragarFavorito clsActionDelete" onclick="clsActionDelete('{{$data->id_producto}}','{{$data->id_favorito}}')"><i class="fa-solid fa-check" style="top: 43px;"></i></a>
                            @else
                            <div id="idActualizarDivFavoritoDiv{{$data->id_producto}}"></div>
                            <a href="javascript:void(0)" id="idActualizarDivFavorito{{$data->id_producto}}" type="button" class="clsBotonAgragarFavorito clsActionAdd" onclick="clsActionAdd('{{$data->id_producto}}')"><i class="fa-regular fa-heart" style="top: 43px;"></i></a>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="product-body product-action-inner">
                        <h3 class="product-title">
                            <a href="/web_shopDetail/{{$data->id_producto}}">{{ $data->titulo }}</a>
                        </h3>

                         @if($data->corte_tiempo_promocion != null)
                            <div class="delivery-badge" style="margin-top: 1rem;">
                                @if(\App\Helpers\Helper::corteTiempoPromocion($data->id_producto) == 'Llega hoy')
                                <p class="clsLlegaHoy"><i class="fas fa-bolt"></i> Llega hoy</p>
                                @else
                                <p class="clsLlegaManana"><i class="fas fa-clock"></i> Llega mañana</p>
                                @endif
                            </div>
                        @endif

                        <div style="display: flex;justify-content: space-between;">
                            <h3 class="product-title" style="margin-top: 1rem;"> S/ {{ $data->precio }}</h3>
                            @if($data->precio_yape != null)
                            <h3 class="product-title" style="margin-top: 1rem;display: flex;"> <span>S/ {{ $data->precio_yape }}</span><img src="{{URL::asset('/imagenes/logo-yape.jpg') }}" alt="Pague con Yape" style="width: auto;height: 2.5rem" /> </h3>
                            @endif
                        </div>

                        <div class="product-content"> <p>{{ $data->descripcion }} </p></div>
                        <div class="ratings-container">
                            <x-star-rating :rating="$data->numero_estrellas ?? 0" label="{{ number_format((float)($data->numero_estrellas ?? 0), 1) }}" />
                        </div>
                    </div>

                </div>

            </div>
        </div>
        @endforeach
    </div>
</div>