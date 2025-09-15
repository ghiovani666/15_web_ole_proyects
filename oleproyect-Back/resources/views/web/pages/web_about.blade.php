@extends('web.base')

<!-- Contenido en el Head de la pagina -->
@section('head_page')
<!-- extras here!!-->
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
@vite(['resources/sass/web_about.scss'])
@endsection
<!-- COOKIES AND POLICE : HEADER-->
@cookieconsentscripts
<!-- Contenido en el Body -->
@section('content')

<!-- Hero Section -->
@include('web.partials.breadcrumb')

<section class="about-section pt-0 mt-5">
    <div class="auto-container">

        <div class="row align-items-center flex-row-reverse">
            <div class="col-lg-6 mb-4 mb-lg-0" data-aos="fade-left">
                <div class="image-box">
                    <img src="{{ $AboutData[2]->url_imagen }}" alt="{{ $AboutData[2]->titulo }}" class="img-fluid rounded shadow-lg">
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-right">
                <div class="content-box-2">
                    <div class="sec-title mb-20">
                        <div class="sub-title">
                            <h3 class="mb-3">{{ $AboutData[2]->titulo }}</h3>
                        </div>
                    </div>
                    <div class="text">
                        {!! (count($AboutData)!=0?str_replace("\n", "<br />", $AboutData[2]->descripcion):'')!!}
                    </div>
                </div>
            </div>
        </div>

        <div class="row align-items-center mb-5">
            <div class="col-lg-6 mb-4 mb-lg-0" data-aos="fade-right">
                <div class="image-box">
                    <img src="{{ $AboutData[0]->url_imagen }}" alt="{{ $AboutData[0]->titulo }}" class="img-fluid rounded shadow-lg">
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <div class="content-box-2">
                    <div class="sec-title mb-20">
                        <div class="sub-title">
                            <h3 class="mb-3">{{ $AboutData[0]->titulo }}</h3>
                        </div>
                    </div>
                    <div class="text">
                        {!! (count($AboutData)!=0?str_replace("\n", "<br />", $AboutData[0]->descripcion):'')!!}
                    </div>
                </div>
            </div>
        </div>

        <div class="row align-items-center flex-row-reverse">
            <div class="col-lg-6 mb-4 mb-lg-0" data-aos="fade-left">
                <div class="image-box">
                    <img src="{{ $AboutData[1]->url_imagen }}" alt="{{ $AboutData[1]->titulo }}" class="img-fluid rounded shadow-lg">
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-right">
                <div class="content-box-2">
                    <div class="sec-title mb-20">
                        <div class="sub-title">
                            <h3 class="mb-3">{{ $AboutData[1]->titulo }}</h3>
                        </div>
                    </div>
                    <div class="text">
                        {!! (count($AboutData)!=0?str_replace("\n", "<br />", $AboutData[1]->descripcion):'')!!}
                    </div>
                </div>
            </div>
        </div>



    </div>
</section>


@endsection
<!-- COOKIES AND POLICE: FOOTER -->
@cookieconsentview
@section('footer_page')
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({
        duration: 800,
        easing: 'ease-in-out',
        once: true
    });
</script>
@endsection