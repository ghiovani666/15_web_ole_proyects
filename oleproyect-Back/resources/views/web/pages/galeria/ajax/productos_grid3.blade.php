<div class="products mb-3">
    <div class="row">
        @foreach($productos as $data)
        <div class="col-6 col-md-4 @if(count($productos) == 1) col-lg-12 @elseif(count($productos) == 2) col-lg-6 @else col-lg-4 @endif">
            @include('web.pages.galeria.ajax.productos_grids')
        </div>
        @endforeach
    </div>
</div>

@if($productos->isEmpty())
<div class="col-12">
    <div class="alert alert-warning">No se encontraron productos con los filtros seleccionados</div>
</div>
@endif