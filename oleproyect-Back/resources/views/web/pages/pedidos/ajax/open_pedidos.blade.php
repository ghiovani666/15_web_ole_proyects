<?php if (count($ProductsComprasArrays) == 0) { ?>
    <div class="empty-orders text-center py-5">
        <i class="mdi mdi-cart-off display-4 text-muted"></i>
        <h3 class="mt-3">@lang('WEB.MENSAJE.FINALIZADO.DETALLE')</h3>
        <p class="text-muted">No tienes pedidos registrados</p>
        <a href="/" class="btn btn-primary mt-3">Ir a comprar</a>
    </div>
<?php } else { ?>
    <div class="orders-container">
        <!-- 1. LISTA DE SUBMENUS IZQUIERDO DROPLIST -->
        <div class="user-profile-card card mb-4">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="mb-0"><i class="mdi mdi-account-circle mr-2"></i> Mis Compras</h5>
                </div>
                <div class="dropdown">
                    <button class="btn btn-outline-secondary dropdown-toggle" type="button" id="profileDropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        Mi perfil
                    </button>
                    <div class="dropdown-menu dropdown-menu-right" aria-labelledby="profileDropdown">
                        <a class="dropdown-item fs-12" href="#"><i class="mdi mdi-map-marker mr-2 idRef64454"></i> Direcciones</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item text-danger fs-12" href="#"><i class="mdi mdi-logout mr-2"></i> Cerrar Sesión</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Orders List -->
        <div class="orders-list">
            @foreach($ProductsComprasArrays as $key => $data1)
            <?php
            $orderData = json_decode(array_keys($data1)[0]);
            $orderSummary = Helpers::cantidadProducto($orderData->codigo_pedido);
            ?>
            <div class="order-card card mb-4">
                <!-- Order Header -->
                <div class="order-header card-header d-flex justify-content-between align-items-center" data-toggle="collapse" href="#orderCollapse{{$key}}" aria-expanded="false">
                    <div class="order-info">
                        <div class="order-id">
                            <i class="mdi mdi-barcode-scan mr-2"></i>
                            <strong>Pedido:</strong> {{$orderData->codigo_pedido}}
                        </div>
                        <div class="order-date small text-muted mt-1">
                            <i class="mdi mdi-calendar mr-1"></i>
                            {{$orderData->created_at}}
                        </div>
                    </div>
                    <div class="order-summary">
                        <span class="badge badge-light mr-3">
                            <i class="mdi mdi-package-variant mr-1"></i> {{$orderSummary["cantidad"]}} items
                        </span>
                        <span class="order-total">
                            <strong>Total: S/ {{number_format($orderSummary["total"], 2)}}</strong>
                        </span>
                        <i class="mdi mdi-chevron-down ml-2 toggle-icon"></i>
                    </div>
                </div>

                <!-- Order Details (Collapsible) -->
                <div id="orderCollapse{{$key}}" class="order-details collapse">
                    <div class="card-body">
                        @foreach($data1 as $key2 => $data2)
                        @foreach($data2 as $key3 => $data3)
                        <div class="order-item row align-items-center py-3 border-bottom">
                            <!-- Product Image -->
                            <div class="col-md-2 col-4">
                                <a href="#" class="product-image-link">
                                    <img src="../{{ $data3->pro_url_imagen }}" alt="{{ $data3->pro_nombre }}" class="img-fluid rounded border" style="max-height: 80px; width: auto;">
                                </a>
                            </div>

                            <!-- Product Info -->
                            <div class="col-md-4 col-8">
                                <h5 class="product-name mb-1">
                                    <a href="/web_shopDetail">{{ $data3->pro_nombre }}</a>
                                </h5>
                                <div class="product-meta text-muted small">
                                    <div><strong>Cantidad:</strong> {{ $data3->pro_cantidad }}</div>
                                    <div><strong>Precio unitario:</strong> S/ {{number_format($data3->pro_precio, 2)}}</div>
                                </div>
                            </div>

                            <!-- Product Actions -->
                            <div class="col-md-6 col-12 mt-3 mt-md-0">
                                <div class="d-flex flex-wrap justify-content-end">

                                    <button onclick="obtenerDetalleProducto('{{$data3->id_pedido}}','{{$data3->id_producto}}')"
                                        class="btn btn-outline-secondary mb-2">
                                        <i class="mdi mdi-eye mr-1"></i> Ver detalles
                                    </button>
                                </div>
                            </div>
                        </div>
                        @endforeach
                        @endforeach
                        

                        
                        <!-- Order Status -->
                        <div class="order-status mt-3 pt-3 border-top">
                            <div class="d-flex justify-content-between align-items-center" >
                                <div class="payment-status">
                                    <span class="badge badge-warning" style="padding: 10px 8px 8px 10px;{{$orderData->comprobante_conforme==1?'background-color: #cdcdcd !important;':''}}"  >
                                        <i class="mdi mdi-cash-multiple mr-1"></i>
                                        @if($orderData->subido_comprobante_url)
                                            {{$orderData->comprobante_conforme==1?'Comprobante aprobado':'Comprobante subido'}}
                                        @else
                                            Pendiente de pago
                                        @endif
                                    </span>
                                </div>
                                <div class="order-actions">
                                    <!-- Botón para subir comprobante con modal -->
                                       @if($orderData->comprobante_conforme!=1)
                                            <button type="button" class="btn btn-outline-primary" data-toggle="modal" data-target="#uploadPaymentModal"  >
                                                <i class="mdi mdi-cloud-upload mr-1"></i>
                                                @if($orderData->subido_comprobante_url)
                                                    Cambiar comprobante
                                                @else
                                                    Subir comprobante
                                                @endif
                                            </button>
                                        @endif
                                 
                                    <a href="#" class="btn btn-sm btn-primary">
                                        <i class="mdi mdi-printer mr-1"></i> Imprimir comprobante
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Modal para subir comprobante -->
                        <div class="modal fade" id="uploadPaymentModal" tabindex="-1" role="dialog" aria-labelledby="uploadPaymentModalLabel" aria-hidden="true">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="uploadPaymentModalLabel">Subir comprobante de pago</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <form id="paymentProofForm" action="{{ route('orders.upload-payment', $orderData->id_pedido) }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        <div class="modal-body">
                                            <div class="container form-group">
                                                <label for="subido_comprobante_url">Seleccione el archivo</label>
                                                <input type="file" class="form-control-file" id="subido_comprobante_url" name="subido_comprobante_url" accept="image/*,.pdf" required>
                                                <small class="form-text text-muted">Formatos aceptados: JPG, PNG, PDF (Máx. 2MB)</small>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                                            <button type="submit" class="btn btn-primary">Subir comprobante</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>



                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Pagination -->
        @if($totalPages > 1)
        <nav class="orders-pagination mt-4">
            <ul class="pagination justify-content-center">
                <li class="page-item {{ $page <= 1 ? 'disabled' : '' }}">
                    <a class="page-link" href="{{ url()->current() . '?page=' . ($page - 1) }}" aria-label="Previous">
                        <i class="mdi mdi-chevron-left"></i> Anterior
                    </a>
                </li>

                @for($i = 1; $i <= $totalPages; $i++)
                    <li class="page-item {{ $i == $page ? 'active' : '' }}">
                    <a class="page-link" href="{{ url()->current() . '?page=' . $i }}">{{ $i }}</a>
                    </li>
                    @endfor

                    <li class="page-item {{ $page >= $totalPages ? 'disabled' : '' }}">
                        <a class="page-link" href="{{ url()->current() . '?page=' . ($page + 1) }}" aria-label="Next">
                            Siguiente <i class="mdi mdi-chevron-right"></i>
                        </a>
                    </li>
            </ul>
        </nav>
        @endif
    </div>
<?php } ?>

<style>
    .orders-container {
        max-width: 1200px;
        margin: 0 auto;
    }

    .user-profile-card {
        background-color: #f8f9fa;
        border: none;
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
    }

    .order-card {
        border: none;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        overflow: hidden;
    }

    .order-header {
        background-color: #fff;
        cursor: pointer;
        transition: all 0.3s;
    }

    .order-header:hover {
        background-color: #f8f9fa;
    }

    .order-header[aria-expanded="true"] .toggle-icon {
        transform: rotate(180deg);
    }

    .order-item {
        transition: background-color 0.2s;
    }

    .order-item:hover {
        background-color: #f8f9fa;
    }

    .product-image-link {
        display: block;
        text-align: center;
    }

    .product-name {
        font-size: 1rem;
        color: #333;
    }

    .empty-orders {
        max-width: 500px;
        margin: 2rem auto;
        padding: 2rem;
        background: #fff;
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    }

    .orders-pagination .page-item.active .page-link {
        background-color: #007bff;
        border-color: #007bff;
    }

    .orders-pagination .page-link {
        color: #007bff;
        margin: 0 5px;
        border-radius: 4px;
    }

    .product-name {
        font-size: 16px;
        line-height: normal;
    }
</style>