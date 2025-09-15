<div class="products mb-3">
    <div class="row">
        @foreach($productos as $data)
            <div class="@if(count($productos) == 1) col-lg-12 @elseif(count($productos) == 2) col-lg-6 @else col-lg-6 @endif">
             @include('web.pages.galeria.ajax.productos_grids')
        </div>
        @endforeach
    </div>
</div>