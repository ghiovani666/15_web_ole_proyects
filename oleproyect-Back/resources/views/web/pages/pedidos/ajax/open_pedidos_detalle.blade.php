<div class="product-detail-container">
    <!-- Product Gallery & Basic Info -->
    <div class="product-gallery-section">
        <div class="row">
            <!-- Product Images -->
            <div class="col-lg-5 col-md-6">
                <div class="product-image-container">
                    <div class="main-image mb-3">
                        <img src="../{{$obtenerProducto[0]->pro_url_imagen}}" alt="{{$obtenerProducto[0]->pro_nombre}}" 
                             class="img-fluid rounded-lg shadow-sm border" id="mainProductImage">
                    </div>
                    <div class="thumbnail-gallery d-flex">
                        <!-- Aquí podrías añadir miniaturas si tienes más imágenes -->
                        <div class="thumbnail-item active mr-2">
                            <img src="../{{$obtenerProducto[0]->pro_url_imagen}}" alt="Thumbnail" 
                                 class="img-thumbnail" style="width: 80px; height: 80px; object-fit: cover;">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Product Info -->
            <div class="col-lg-7 col-md-6">
                <div class="product-info-container p-4 bg-white rounded-lg shadow-sm">
                    <!-- Product Title -->
                    <h1 class="product-title ">{{$obtenerProducto[0]->pro_nombre}}</h1>
                    
                    <!-- Rating & Reviews (puedes implementarlo si tienes este dato) -->
                    <div class="product-rating mb-3">
                        <div class="stars">
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star-half-alt text-warning"></i>
                            <span class="ml-2 text-muted">(24 valoraciones)</span>
                        </div>
                    </div>
                    
                    <!-- Price Section -->
                    <div class="price-section ">
                        <div class="current-price d-flex align-items-center">
                            <span class="price-amount h3 text-primary font-weight-bold">S/ {{number_format($obtenerProducto[0]->pro_precio, 2)}}</span>
                            <span class="discount-badge ml-3 badge badge-danger">76% OFF</span>
                        </div>
                        <div class="original-price">
                            <del class="text-muted">$28.97</del>
                            <span class="text-success ml-2 small">Ahorras S/ 4.13</span>
                        </div>
                    </div>
                    
                    <!-- Product Description -->
                    <div class="product-description ">
                        <h5 class="section-title">Descripción</h5>
                        <div class="description-text">
                            {!!(count($obtenerProducto)!=0?str_replace("\n", "<br />",$obtenerProducto[0]->pro_descripcion):'')!!}
                        </div>
                    </div>
                    
                    <!-- Quantity Selector -->
                    <div class="quantity-selector ">
                        <h5 class="section-title">Cantidad</h5>
                        <div class="input-group quantity-control" style="width: 150px;">
                            <input type="text" class="form-control text-center" value="{{$obtenerProducto[0]->pro_cantidad}}" 
                                   id="txt_cantidad" name="txt_cantidad" disabled>
                        </div>
                    </div>
                    
                    <!-- Product Policies -->
                    <div class="product-policies">
                        <h5 class="section-title">Políticas del producto</h5>
                        <ul class="policy-list list-unstyled">
                            <li class="">
                                <i class="fas fa-check-circle text-success mr-2"></i>
                                <span>Protección del comprador garantizada</span>
                            </li>
                            <li class="">
                                <i class="fas fa-check-circle text-success mr-2"></i>
                                <span>Reembolso completo si no recibe su pedido</span>
                            </li>
                            <li class="">
                                <i class="fas fa-check-circle text-success mr-2"></i>
                                <span>Devoluciones aceptadas si el producto no es como se describe</span>
                            </li>
                            <li>
                                <i class="fas fa-check-circle text-success mr-2"></i>
                                <span>Envío rápido y seguro</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Product Tabs Section -->
    <div class="product-tabs-section mt-5">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <ul class="nav nav-tabs product-detail-tabs" id="productTabs" role="tablist">
                    @foreach($obtenerFichaTecnica as $keys_ => $item_)
                    <li class="nav-item">
                        <a class="nav-link {{$item_->orden ==1 ? 'active':'' }}" 
                           id="tab-{{$item_->orden}}" data-toggle="tab" href="#fichaTecnica{{$item_->orden}}" 
                           role="tab" aria-controls="fichaTecnica{{$item_->orden}}" 
                           aria-selected="{{$item_->orden ==1 ? 'true' : 'false'}}">
                           {{$item_->titulo}}
                        </a>
                    </li>
                    @endforeach
                </ul>
                
                <div class="tab-content p-4" id="productTabsContent">
                    @foreach($obtenerFichaTecnica as $keys_ => $item_)
                    <div class="tab-pane fade {{$item_->orden ==1 ? 'show active':'' }}" 
                         id="fichaTecnica{{$item_->orden}}" role="tabpanel" 
                         aria-labelledby="tab-{{$item_->orden}}">
                        <div class="tab-content-inner">
                            {!! (count($obtenerFichaTecnica)!=0?str_replace("\n", "<br />", $item_->descripcion):'')!!}
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

</div>

<style>
    .product-detail-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 20px 15px;
    }
    
    .product-image-container {
        position: relative;
    }
    
    .main-image {
        border: 1px solid #eee;
        border-radius: 8px;
        overflow: hidden;
        background: #fff;
        text-align: center;
        padding: 20px;
    }
    
    .main-image img {
        max-height: 400px;
        width: auto;
        object-fit: contain;
    }
    
    .thumbnail-item {
        cursor: pointer;
        transition: all 0.3s;
    }
    
    .thumbnail-item:hover {
        opacity: 0.8;
    }
    
    .thumbnail-item.active {
        border: 2px solid #007bff;
    }
    
    .product-info-container {
        height: 100%;
    }
    
    .product-title {
        font-size: 1.8rem;
        font-weight: 600;
        color: #333;
    }
    
    .price-section {
        padding: 15px;
        background-color: #f8f9fa;
        border-radius: 6px;
    }
    
    .price-amount {
        color: #d32f2f;
    }
    
    .discount-badge {
        font-size: 0.9rem;
        padding: 5px 10px;
    }
    
    .section-title {
        font-size: 1.1rem;
        font-weight: 600;
        margin-bottom: 10px;
        color: #555;
    }
    
    .description-text {
        line-height: 1.6;
        color: #555;
    }
    
    .quantity-control .btn {
        width: 40px;
    }
    
    .quantity-control input {
        font-weight: bold;
    }
    
    .action-buttons .btn {
        padding: 12px;
        font-size: 1.1rem;
    }
    
    .policy-list i {
        width: 20px;
    }
    
    .product-detail-tabs {
        border-bottom: 1px solid #dee2e6;
    }
    
    .product-detail-tabs .nav-link {
        color: #555;
        font-weight: 500;
        padding: 12px 20px;
        border: none;
    }
    
    .product-detail-tabs .nav-link.active {
        color: #007bff;
        background-color: transparent;
        border-bottom: 3px solid #007bff;
    }
    
    .product-detail-tabs .nav-link:hover:not(.active) {
        color: #007bff;
        border-bottom: 3px solid #f8f9fa;
    }
    
    .tab-content-inner {
        line-height: 1.8;
    }
    
    @media (max-width: 767.98px) {
        .product-title {
            font-size: 1.5rem;
        }
        
        .main-image img {
            max-height: 300px;
        }
        
        .product-detail-tabs .nav-link {
            padding: 8px 12px;
            font-size: 0.9rem;
        }
    }
</style>

<script>
    // Funcionalidad para cambiar imágenes al hacer clic en miniaturas
    $(document).ready(function() {
        $('.thumbnail-item').click(function() {
            $('.thumbnail-item').removeClass('active');
            $(this).addClass('active');
            var newSrc = $(this).find('img').attr('src');
            $('#mainProductImage').attr('src', newSrc);
        });
        
        // Control de cantidad
        $('#increment-qty').click(function() {
            var currentVal = parseInt($('#txt_cantidad').val());
            if (currentVal < 1000) {
                $('#txt_cantidad').val(currentVal + 1);
            }
        });
        
        $('#decrement-qty').click(function() {
            var currentVal = parseInt($('#txt_cantidad').val());
            if (currentVal > 1) {
                $('#txt_cantidad').val(currentVal - 1);
            }
        });
    });
</script>