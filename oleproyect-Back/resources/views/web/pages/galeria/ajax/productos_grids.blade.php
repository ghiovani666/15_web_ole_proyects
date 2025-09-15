<div class="product product-11 text-left clscardProductos">
    <figure class="product-media" style="margin-bottom: 2rem;">
        <a href="{{url('/web_shopDetail')}}/{{$data->id_producto}}" class="clsMenuLista">
            <img src="{{ URL::asset($data->url_imagen) }}" alt="Product image" class="product-image clsImagenTamanoFijo">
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
        <h6 class="product-title_">
            <a href="{{url('/web_shopDetail')}}/{{$data->id_producto}}">{{ Str::limit($data->titulo, 40) }} </a>
        </h6>
        @if($data->corte_tiempo_promocion != null)
            <div class="delivery-badge">
                @if(\App\Helpers\Helper::corteTiempoPromocion($data->id_producto) == 'Llega hoy')
                <p class="clsLlegaHoy"><i class="fas fa-bolt"></i> Llega hoy</p>
                @else
                <p class="clsLlegaManana"><i class="fas fa-clock"></i> Llega mañana</p>
                @endif
            </div>
        @endif

        <div style="display: flex;justify-content: space-around;">
            <h3 class="product-price" style="margin-top: 1rem;"> S/ {{ $data->precio }}</h3>
            @if($data->precio_yape != null)
            <h3 class="product-price" style="margin-top: 1rem;"> S/ {{ $data->precio_yape }}<img src="{{URL::asset('/imagenes/logo-yape.jpg') }}" alt="Pague con Yape" style="width: auto;height: 2.5rem" /> </h3>
            @endif
        </div>
        
    </div>

    <div class="clsBorderBoton">
        <a href="{{url('/web_shopDetail')}}/{{$data->id_producto}}" class="btn-product btn-cart"><span class="clsColorWhite">Añadir carrito</span></a>
    </div>

</div>