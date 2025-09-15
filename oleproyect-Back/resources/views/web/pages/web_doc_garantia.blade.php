@extends('web.base')

<!-- Contenido en el Head de la pagina -->
@section('head_page')
<!-- extras here!!-->

@endsection
<!-- COOKIES AND POLICE : HEADER-->
@cookieconsentscripts
<!-- Contenido en el Body -->
@section('content')
<!-- Start breadcrumb -->
@include('web.partials.breadcrumb')

<div class="container">
    <div class="container">
        <h3 class="section-title text-center">{{$terminosData[0]->titulo}}</h3>
        <div class="description-text">
            {!!(count($terminosData)!=0?str_replace("\n", "",$terminosData[0]->descripcion):'')!!}
        </div>
    </div>
</div>

@endsection
<!-- COOKIES AND POLICE: FOOTER -->
@cookieconsentview
@section('footer_page')
@if(session('success'))
<script>
    toastr.success("{{ session('success') }}");
</script>
@endif
@endsection