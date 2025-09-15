@extends('web.base')

<!-- Contenido en el Head de la pagina -->
@section('head_page')
<!-- extras here!!-->
<style>
    .summary-table-values {
        text-align: right;
        /* font-weight: bold; */
    }
</style>
@endsection

<!-- COOKIES AND POLICE : HEADER-->
@cookieconsentscripts

<!-- Contenido en el Body -->
@section('content')

<!-- Start All Title Box -->
@include('web.partials.breadcrumb')
<!-- End All Title Box -->
<div class="container pt-6">
    <div class="cart">
        <div class="container">
            <div id="idRefreshLoad">
                <div class="row">
                    <div class="col-lg-9">
                        <table class="table table-cart table-mobile">
                            <thead>
                                <tr>
                                    <th>Producto</th>
                                    <th>Precio</th>
                                    <th>Cantidad</th>
                                    <th>Total</th>
                                    <th></th>
                                </tr>
                            </thead>

                            <tbody id="idTableRow">
                                @php
                                    $subtotal = 0;
                                    $igvTotal = 0;
                                @endphp
                                
                                @foreach($cartItems as $cartItem)
                                @php
                                    // Calcular subtotal e IGV para cada producto
                                    $itemTotal = $cartItem->price * $cartItem->qty;
                                    $itemSubtotal = $itemTotal / 1.18;
                                    $itemIgv = $itemTotal - $itemSubtotal;
                                    
                                    $subtotal += $itemSubtotal;
                                    $igvTotal += $itemIgv;
                                @endphp
                                <tr id="clsEliminarRowa_{{$cartItem->rowId}}">
                                    <td class="product-col">
                                        <div class="product">
                                            <figure class="product-media">
                                                <a href="#">
                                                    <img src="{{$cartItem->options->img}}" alt="Product image">
                                                </a>
                                            </figure>
                                            <h3 class="product-title">
                                                <a href="/web_shopDetail/{{ $cartItem->options->id_producto }}">{{ $cartItem->name }}</a>
                                            </h3>
                                        </div>
                                    </td>
                                    <td class="price-col">S/ {{number_format($cartItem->price, 2)}}</td>

                                    <td class="quantity-col">
                                        <div class="cart-product-quantity">
                                            <input type="number" class="form-control clsChangeLista" value="{{$cartItem->qty}}" isPrecio="{{$cartItem->price}}" isRowId="{{$cartItem->rowId}}" min="1" max="10" step="1" data-decimals="0" required>
                                        </div>
                                    </td>
                                    <td class="total-col"><span class="txt_total_{{$cartItem->rowId}}">S/ {{number_format(($cartItem->price*$cartItem->qty),2)}}</span></td>
                                    <td class="remove-col">
                                        <a rel="nofollow" title="Eliminar" onclick="getRemoveProduct('{{$cartItem->rowId}}')" class="btn-remove" id="delete_{{$cartItem->rowId}}" href="javascript:void(0)"><i class="icon-close"></i></a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div><!-- End .col-lg-9 -->
                    
                    <aside class="col-lg-3">
                        <div class="summary summary-cart">
                            <h3 class="summary-title">Monto Total</h3>

                            <table class="table table-summary">
                                <tbody>
                                    <tr class="summary-subtotal">
                                        <td>Subtotal:</td>
                                        <td class="summary-table-values">S/ <span id="txtSubtotal">{{ number_format($subtotal, 2) }}</span></td>
                                    </tr>
                                    <tr class="summary-subtotal">
                                        <td>IGV(18%):</td>
                                        <td class="summary-table-values">S/ <span id="txtIgv">{{ number_format($igvTotal, 2) }}</span></td>
                                    </tr>
                                    <tr class="summary-shipping">
                                        <td>Costo de envío:</td>
                                        <td>&nbsp;</td>
                                    </tr>

                                    <tr class="summary-shipping-row">
                                        <td>
                                            <div class="custom-control custom-radio">
                                                <input type="radio" id="free-shipping" name="shipping" class="custom-control-input" checked>
                                                <label class="custom-control-label" for="free-shipping">Pago en agencia</label>
                                            </div>
                                        </td>
                                        <td class="summary-table-values"></td>
                                    </tr>
                                    <tr class="summary-total">
                                        <td>Total:</td>
                                        <td class="summary-table-values">S/ <span id="txtTotal">{{ number_format($subtotal + $igvTotal, 2) }}</span></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <a href="/web_checkout/index" class="btn btn btn-primary btn-block mb-3">
                         <svg xmlns="http://www.w3.org/2000/svg" height="24" viewBox="0 0 24 24" id="money-bill"><path fill="#FFFFFF" d="M6,11a1,1,0,1,0,1,1A1,1,0,0,0,6,11Zm12,0a1,1,0,1,0,1,1A1,1,0,0,0,18,11Zm2-6H4A3,3,0,0,0,1,8v8a3,3,0,0,0,3,3H20a3,3,0,0,0,3-3V8A3,3,0,0,0,20,5Zm1,11a1,1,0,0,1-1,1H4a1,1,0,0,1-1-1V8A1,1,0,0,1,4,7H20a1,1,0,0,1,1,1ZM12,9a3,3,0,1,0,3,3A3,3,0,0,0,12,9Zm0,4a1,1,0,1,1,1-1A1,1,0,0,1,12,13Z"></path></svg>

                            <span class="ml-2">Finalizar Compra</span>
                        </a>
                    </aside>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

<!-- COOKIES AND POLICE: FOOTER -->
@cookieconsentview

@section('footer_page')
<script>
    // Al cargar la página, inicializar los cálculos
    $(document).ready(function() {
        calcularTotales();
        
        // Manejar cambio de método de envío
        $('input[name="shipping"]').change(function() {
            calcularTotales();
        });
    });

    // Función para calcular todos los totales
    function calcularTotales() {
        let subtotal = 0;
        let igv = 0;
        let total = 0;
        let costoEnvio = 0;
        
        // Calcular costo de envío según la opción seleccionada
        const selectedShipping = $('input[name="shipping"]:checked').attr('id');
        switch(selectedShipping) {
            case 'standart-shipping':
                costoEnvio = 15.00;
                break;
            case 'express-shipping':
                costoEnvio = 25.00;
                break;
            default:
                costoEnvio = 0.00;
        }
        
        // Calcular subtotal e IGV de todos los productos
        $('#idTableRow tr').each(function() {
            const cantidad = $(this).find('.clsChangeLista').val();
            const precio = $(this).find('.clsChangeLista').attr('isPrecio');
            const totalProducto = cantidad * precio;
            
            subtotal += totalProducto / 1.18;
            igv += totalProducto - (totalProducto / 1.18);
        });
        
        // Calcular total final
        total = subtotal + igv + costoEnvio;
        
        // Actualizar valores en la interfaz
        $('#txtSubtotal').text(subtotal.toFixed(2));
        $('#txtIgv').text(igv.toFixed(2));
        $('#txtTotal').text(total.toFixed(2));
    }

    // Cuando cambia la cantidad de un producto
    $('.clsChangeLista').on('change keyup', function() {
        const rowId = $(this).attr('isRowId');
        const precio = parseFloat($(this).attr('isPrecio'));
        const cantidad = parseInt($(this).val());
        const totalProducto = precio * cantidad;
        
        // Actualizar el total del producto
        $('.txt_total_' + rowId).text('S/ ' + totalProducto.toFixed(2));
        
        // Recalcular todos los totales
        calcularTotales();
        
        // Actualizar en el servidor
        getUpdateProduct(rowId, cantidad);
    });

    // Función para actualizar producto en el servidor
    function getUpdateProduct(idProducto, cantidad) {
        axios.post('/web_shopDetail_actualizar', {
            'id_producto': idProducto,
            'cantidad': cantidad,
        })
        .then(function(response) {
            console.log('Producto actualizado');
        })
        .catch(function(error) {
            console.error('Error al actualizar producto:', error);
        });
    }

    // Función para eliminar producto
    function getRemoveProduct(idProducto) {
        // Eliminar visualmente la fila
        $('#clsEliminarRowa_' + idProducto).remove();
        
        // Recalcular totales
        calcularTotales();
        
        // Eliminar del servidor
        axios.post('/web_shopDetail_eliminar', {
            'id_producto': idProducto,
        })
        .then(function(response) {
            console.log('Producto eliminado');
        })
        .catch(function(error) {
            console.error('Error al eliminar producto:', error);
        });
    }
</script>
@endsection