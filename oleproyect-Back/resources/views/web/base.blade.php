<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <!-- Google Tag Manager -->
    <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer','GTM-K9X6N4XB');</script>
    <!-- End Google Tag Manager -->


    <!-- Mobile Metas -->
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Site Metas -->
    <title>Capre</title>
    <meta name="keywords" content="Template Capre">
    <meta name="description" content="">
    <meta name="author" content="p-themes">

    <!-- Site Icons -->
    <link rel="shortcut icon" href="#" type="#">
    <link rel="apple-touch-icon" href="#">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Default CSS -->
    @section('head')
    @include('web.partials.head')
    @show
    @vite([
    'resources/sass/customise_01.scss'
    ,'resources/sass/login.scss'
    ,'resources/sass/whatsApp.scss'
    ,'resources/js/customise_01.js'

    ])
    <!-- CSS Page para las paginas a instanciar -->
    @yield('head_page')

</head>

<body class="clsFondoGris">
    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-K9X6N4XB" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->

    <!-- Header para todas las paginas -->
    @include('web.partials.header.menu')

    @yield('content')
    <!-- Footer para todas las paginas -->
    @include('web.partials.footer')

    <!-- Codigo JS para todas las paginas -->
    @include('sweetalert::alert')
    @include('web.partials.footer_js')
    @stack('scripts')
    @yield('footer_page')


</body>

</html>