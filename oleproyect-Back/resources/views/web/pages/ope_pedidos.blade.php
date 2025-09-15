@extends('web.base')

<!-- Contenido en el Head de la pagina -->
@section('head_page')
<!-- extras here!!-->
@endsection
<!-- COOKIES AND POLICE : HEADER-->
@cookieconsentscripts
<!-- Contenido en el Body -->
@section('content')
<!-- https://codepen.io/AndreasFrontDev/pen/rLyjPN -->
<style>

</style>
<div class="container-fluid pt-6">
    <div class="page-content">
        <div class="dashboard">
          
                <div class="row">
                    <aside class="col-md-2 col-lg-2">
                        <ul class="nav nav-dashboard flex-column mb-3 mb-md-0" role="tablist">

                            <li class="nav-item">
                                <a class="nav-link" id="tab-bienvenidos-link" data-toggle="tab" href="#tab-bienvenidos" role="tab" aria-controls="tab-bienvenidos" aria-selected="false">
                                    <i class="fa fa-home" style="margin-right: 5px;"></i><label style="cursor: pointer;">Inicio</label>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link active" id="link_misPedidos_" onclick="btnInicio()" data-toggle="tab" href="#link_misPedidos" role="tab" aria-controls="tab-orders" aria-selected="false">
                                    <i class="fa fa-shopping-cart" style="margin-right: 5px;"></i><label style="cursor: pointer;">Mis Compras</label>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="link_miPerfil_" data-toggle="tab" href="#link_miPerfil" role="tab" aria-controls="tab-downloads" aria-selected="false">
                                    <i class="fa fa-user" style="margin-right: 5px;"></i><label style="cursor: pointer;">Mi perfil</label>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="tab-direccion-link" data-toggle="tab" href="#tab-direccion" role="tab" aria-controls="tab-direccion" aria-selected="false">
                                    <i class="fa fa-map-marker" style="margin-right: 5px;"></i> <label style="cursor: pointer;">Direcciones</label>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="tab-inicio-link" data-toggle="tab" href="#tab-inicio" role="tab" aria-controls="tab-cerrar" aria-selected="false">
                                    <i class="fa fa-power-off" style="margin-right: 5px;"></i> <label style="cursor: pointer;">Cerrar Session</label>
                                </a>
                            </li>

                        </ul>
                    </aside><!-- End .col-lg-3 -->

                    <div class="col-md-10 col-lg-10">
                        <div class="tab-content">


                            <div class="tab-pane fade show active" id="link_misPedidos" role="tabpanel" aria-labelledby="link_misPedidos">
                                <div class="idBodyGaleria">
                                    @include('web.pages.pedidos.ajax.open_pedidos')
                                </div>
                            </div>


                            <div class="tab-pane fade" id="tab-downloads" role="tabpanel">
                                <p>No downloads available yet.</p>
                                <a href="#" class="btn btn-outline-primary-2"><span>GO SHOP</span>
                                    <i class="icon-long-arrow-right"></i></a>
                            </div><!-- .End .tab-pane -->

                            <div class="tab-pane fade" id="tab-direccion" role="tabpanel">
                                <p>Las siguientes direcciones se utilizarán en la página de pago de forma predeterminada..</p>

                                <div class="row">
                                    <div class="col-lg-6">
                                        <div class="card card-dashboard">
                                            <div class="card-body">
                                                <h3 class="card-title">Dirección de origen o Remitente</h3><!-- End .card-title -->

                                                <form action="#">
                                                    @csrf
                                                    <div class="row">
                                                        <div class="col-sm-12">
                                                            <label>Dirección *</label>
                                                            <input type="text" class="form-control" name="txt_nombre" required>
                                                        </div>

                                                    </div>

                                                    <div class="row">
                                                        <div class="col-sm-4">
                                                            <label>Departamento *</label>
                                                            <input type="text" class="form-control" name="txt_nombre" required>
                                                        </div>

                                                        <div class="col-sm-4">
                                                            <label>Provincia *</label>
                                                            <input type="text" class="form-control" name="txt_apellido" required>
                                                        </div>
                                                        <div class="col-sm-4">
                                                            <label>Distrito *</label>
                                                            <input type="text" class="form-control" name="txt_email" required>
                                                        </div>
                                                    </div>

                                                </form>


                                            </div><!-- End .card-body -->
                                        </div><!-- End .card-dashboard -->
                                    </div><!-- End .col-lg-6 -->

                                    <div class="col-lg-6">
                                        <div class="card card-dashboard">
                                            <div class="card-body">
                                                <h3 class="card-title">Dirección de envio o Destinatario</h3><!-- End .card-title -->


                                                <form action="#">
                                                    @csrf
                                                    <div class="row">
                                                        <div class="col-sm-12">
                                                            <label>Dirección *</label>
                                                            <input type="text" class="form-control" name="txt_nombre" required>
                                                        </div>

                                                    </div>

                                                    <div class="row">
                                                        <div class="col-sm-4">
                                                            <label>Departamento *</label>
                                                            <input type="text" class="form-control" name="txt_nombre" required>
                                                        </div>

                                                        <div class="col-sm-4">
                                                            <label>Provincia *</label>
                                                            <input type="text" class="form-control" name="txt_apellido" required>
                                                        </div>
                                                        <div class="col-sm-4">
                                                            <label>Distrito *</label>
                                                            <input type="text" class="form-control" name="txt_email" required>
                                                        </div>
                                                    </div>

                                                </form>
                                            </div><!-- End .card-body -->
                                        </div><!-- End .card-dashboard -->
                                    </div><!-- End .col-lg-6 -->
                                </div><!-- End .row -->
                            </div><!-- .End .tab-pane -->

                            <div class="tab-pane fade" id="link_miPerfil" role="tabpanel">
                                <form action="#">
                                    @csrf
                                    <div class="row">
                                        <div class="col-sm-4">
                                            <label>Nombres *</label>
                                            <input type="text" class="form-control" name="txt_nombre" required>
                                        </div>

                                        <div class="col-sm-4">
                                            <label>Apellidos *</label>
                                            <input type="text" class="form-control" name="txt_apellido" required>
                                        </div>
                                        <div class="col-sm-4">
                                            <label>Correo electrónico *</label>
                                            <input type="text" class="form-control" name="txt_email" required>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-sm-4">
                                            <label>Documento de identidad</label>
                                            <input type="text" class="form-control" name="txt_documento" required>
                                        </div>

                                        <div class="col-sm-4">
                                            <label>Celular *</label>
                                            <input type="text" class="form-control" name="txt_celular" required>
                                        </div>
                                        <div class="col-sm-4">
                                            <label>Fecha de nacimiento *</label>
                                            <input type="date" class="form-control" name="txt_fecha_nacimiento" required>
                                        </div>

                                    </div>
                                    <p>
                                        Autorizo el tratamiento de mis datos para fines de prospección y promoción comercial por parte de Capre.
                                    </p>

                                    <button type="submit" class="btn btn-outline-primary-2">
                                        <span>Guardar Cambios</span>
                                        <i class="icon-long-arrow-right"></i>
                                    </button>
                                </form>
                            </div><!-- .End .tab-pane -->

                            <div class="tab-pane fade" id="tab-bienvenidos" role="tabpanel">
                                <h5> Bienvenidos</h5>
                            </div>

                        </div>
                    </div><!-- End .col-lg-9 -->
                </div><!-- End .row -->
             
        </div>
    </div>
</div>

@endsection
<!-- COOKIES AND POLICE: FOOTER -->
@cookieconsentview
@section('footer_page')

<!--====== web index ======-->
<script type="text/javascript" src="{{ URL::asset('assets/js/index/index.js') }}"></script>
<script>
    function obtenerDetalleProducto(id_pedido, id_producto) {
        obtenerDetalle(id_pedido, id_producto);
    }

    function btnInicio() {
        listar_pedidos_paginar(1);
    }


    $(document).on('click', '.pagination_1 a', function(event) {
        event.preventDefault();
        const pagina = $(this).attr('href').split('page=')[1];
        listar_pedidos_paginar(pagina);
    });

    function listar_pedidos_paginar(pagina) {
        const _token = $("input[name=_token]").val();
        $.ajax({
            dataType: 'html',
            url: "/ope_pedidos/listar_pedidos_paginar",
            method: "POST",
            data: {
                _token: _token,
                page: pagina
            },
            success: function(response) {
                $('.idBodyGaleria').html(response);
            }
        });
    }

    function obtenerDetalle(id_pedido, id_producto) {
        const _token = $("input[name=_token]").val();
        $.ajax({
            dataType: 'html',
            url: "/ope_pedidos/listar_pedidos_obtener",
            method: "POST",
            data: {
                _token: _token,
                id_pedido: id_pedido,
                id_producto: id_producto,
            },
            success: function(response) {
                $('.idBodyGaleria').html(response);
            }
        });
    }
</script>
<script>
    // Animación para el acordeón
    $(document).ready(function() {
        $('.order-header').click(function() {
            $(this).find('.toggle-icon').toggleClass('mdi-chevron-up mdi-chevron-down');
        });
    });
</script>



<!-- JavaScript para manejar la subida -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('paymentProofForm');
    
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(form);
        
        
        fetch(form.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if(data.success) {
                location.reload(); // Recargar para ver los cambios
            } else {
                alert(data.message || 'Error al subir el comprobante');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Ocurrió un error al subir el archivo');
        });
    });
});
</script>
@endsection