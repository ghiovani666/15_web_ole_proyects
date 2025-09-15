<div class="products mb-3">
    <div class="row">
        @foreach($productos as $data)
          <div class="col-6 col-md-4 col-lg-4 @if(count($productos) == 1) col-xl-12 @elseif(count($productos) == 2) col-xl-6 @else col-xl-3 @endif">
            @include('web.pages.galeria.ajax.productos_grids')
        </div>
        @endforeach
    </div>
</div>