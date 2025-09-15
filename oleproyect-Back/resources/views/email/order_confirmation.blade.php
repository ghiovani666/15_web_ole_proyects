<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmación de Pedido - {{ $pedido['codigo_pedido'] }}</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f7f9fc;
            padding: 20px;
        }
        
        .email-container {
            max-width: 650px;
            margin: 0 auto;
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        }
        
        .header {
            background: linear-gradient(135deg, #4b6cb7 0%, #182848 100%);
            color: white;
            padding: 30px 20px;
            text-align: center;
        }
        
        .logo-container {
            margin-bottom: 20px;
        }
        
        .logo {
            max-width: 180px;
            height: auto;
        }
        
        .header h1 {
            font-size: 28px;
            font-weight: 600;
            margin-bottom: 10px;
        }
        
        .header p {
            font-size: 16px;
            opacity: 0.9;
        }
        
        .order-number {
            background-color: rgba(255, 255, 255, 0.15);
            display: inline-block;
            padding: 8px 16px;
            border-radius: 20px;
            margin-top: 15px;
            font-weight: 500;
        }
        
        .content {
            padding: 30px;
        }
        
        .section {
            margin-bottom: 30px;
            padding: 25px;
            background: #ffffff;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.03);
            border: 1px solid #eaeef2;
        }
        
        .section-title {
            font-size: 20px;
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 20px;
            padding-bottom: 12px;
            border-bottom: 2px solid #4b6cb7;
            display: flex;
            align-items: center;
        }
        
        .section-title i {
            margin-right: 10px;
            color: #4b6cb7;
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
        }
        
        .info-item {
            /* margin-bottom: 15px; */
        }
        
        .info-label {
            font-weight: 500;
            color: #4a5568;
            margin-bottom: 5px;
            font-size: 14px;
        }
        
        .info-value {
            font-weight: 600;
            color: #2d3748;
            font-size: 16px;
        }
        
        .status-badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 500;
        }
        
        .status-pending {
            background-color: #fff4e6;
            color: #f39c12;
        }
        
        .status-processing {
            background-color: #e1f0ff;
            color: #3498db;
        }
        
        .status-shipped {
            background-color: #d4edda;
            color: #28a745;
        }
        
        .status-completed {
            background-color: #d1ecf1;
            color: #17a2b8;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 1px 6px rgba(0, 0, 0, 0.05);
        }
        
        th {
            background-color: #4b6cb7;
            color: white;
            padding: 15px;
            text-align: left;
            font-weight: 500;
        }
        
        td {
            padding: 15px;
            border-bottom: 1px solid #eaeef2;
        }
        
        tr:last-child td {
            border-bottom: none;
        }
        
        .text-right {
            text-align: right;
        }
        
        .summary-row {
            font-weight: 600;
            background-color: #f8f9fa;
        }
        
        .total-row {
            font-weight: 700;
            font-size: 18px;
            background-color: #e1f0ff;
            color: #2d3748;
        }
        
        .payment-info {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-top: 20px;
            border-left: 4px solid #4b6cb7;
        }
        
        .bank-details {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
            margin-top: 15px;
        }
        
        .bank-item {
            margin-bottom: 10px;
        }
        
        .footer {
            text-align: center;
            padding: 25px;
            background: #2d3748;
            color: #cbd5e0;
            font-size: 14px;
        }
        
        .footer a {
            color: #fff;
            text-decoration: none;
        }
        
        .social-links {
            margin: 15px 0;
        }
        
        .social-links a {
            display: inline-block;
            margin: 0 10px;
            color: #cbd5e0;
            font-size: 16px;
        }
        
        .contact-info {
            margin-top: 15px;
            line-height: 1.8;
        }
        
        .divider {
            height: 1px;
            background: linear-gradient(to right, transparent, #eaeef2, transparent);
            margin: 25px 0;
        }
        
        @media (max-width: 600px) {
            .info-grid {
                grid-template-columns: 1fr;
            }
            
            .bank-details {
                grid-template-columns: 1fr;
            }
            
            .header h1 {
                font-size: 24px;
            }
            
            th, td {
                padding: 12px 10px;
            }
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="header">
            <div class="logo-container">
                <img src="{{ asset('/imagenes/capre_login_white.svg') }}" alt="Capre Perú" class="logo">
            </div>
            <h1>¡Gracias por tu compra!</h1>
            <p>Tu pedido ha sido recibido y está siendo procesado.</p>
            <div class="order-number">Pedido #{{ $pedido['codigo_pedido'] }}</div>
        </div>

        <div class="content">
            <div class="section">
                <h2 class="section-title">📦 Detalles del Pedido</h2>
                <div class="info-grid">
                    <div class="info-item">
                        <div class="info-label">Número de Pedido</div>
                        <div class="info-value">{{ $pedido['codigo_pedido'] }}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Número de Boleta</div>
                        <div class="info-value">{{ $pedido['codigo_boleta_o_factura'] }}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Fecha</div>
                        <div class="info-value">{{ date('d/m/Y H:i', strtotime($pedido['created_at'])) }}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Estado</div>
                        <div class="info-value">
                            @if($pedido['estado'] == 1)
                                <span class="status-badge status-pending">Pendiente de pago</span>
                            @elseif($pedido['estado'] == 2)
                                <span class="status-badge status-processing">En proceso</span>
                            @elseif($pedido['estado'] == 3)
                                <span class="status-badge status-shipped">Enviado</span>
                            @elseif($pedido['estado'] == 4)
                                <span class="status-badge status-completed">Completado</span>
                            @else
                                <span class="status-badge">Estado desconocido</span>
                            @endif
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Método de Pago</div>
                        <div class="info-value">
                            @if($pedido['radio_metodo_pago'] == 1)
                            Pago contra entrega
                            @elseif($pedido['radio_metodo_pago'] == 2)
                            Tarjeta de Crédito/Débito
                            @elseif($pedido['radio_metodo_pago'] == 3)
                            Transferencia Bancaria
                            @else
                                No especificado
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="section">
                <h2 class="section-title">👤 Información del Cliente</h2>
                <div class="info-grid">
                    <div class="info-item">
                        <div class="info-label">Nombre</div>
                        <div class="info-value">{{ $pedido['direccion_envio_nombre'] }} {{ $pedido['direccion_envio_apellido'] }}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Email</div>
                        <div class="info-value">{{ $pedido['direccion_envio_correo'] }}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">DNI</div>
                        <div class="info-value">{{ $pedido['direccion_envio_dni'] }}</div>
                    </div>
                </div>
                
                <div class="divider"></div>
                
                <h3 style="margin-bottom: 15px; color: #2d3748;">📍 Dirección de Envío</h3>
                <div class="info-value">
                    {{ $pedido['direccion_envio_ubicacion'] }}<br>
                    {{ $pedido['direccion_envio_distrito'] }}, {{ $pedido['direccion_envio_ciudad'] }}<br>
                    {{ $pedido['direccion_envio_pais'] }}
                </div>
            </div>

            <!-- Tabla de productos del pedido -->
            @if(isset($pedido['productos']) && count($pedido['productos']) > 0)
            <div class="section">
                <h2 class="section-title">🛒 Productos</h2>
                <table>
                    <thead>
                        <tr>
                            <th>Producto</th>
                            <th>Cantidad</th>
                            <th>Precio Unitario</th>
                            <th class="text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $subtotal = 0;
                            $igvTotal = 0;
                        @endphp
                        
                        @foreach($pedido['productos'] as $producto)
                        @php
                            // Calcular subtotal e IGV para cada producto
                            $itemTotal = $producto->price * $producto->qty;
                            $itemSubtotal = $itemTotal / 1.18;
                            $itemIgv = $itemTotal - $itemSubtotal;
                            
                            $subtotal += $itemSubtotal;
                            $igvTotal += $itemIgv;
                        @endphp
                        <tr>
                            <td>{{ $producto->name }}</td>
                            <td>{{ $producto->qty }}</td>
                            <td>S/ {{ number_format($producto->price, 2) }}</td>
                            <td class="text-right">S/ {{ number_format($producto->price * $producto->qty, 2) }}</td>
                        </tr>
                        @endforeach
                        
                        <!-- Subtotal -->
                        <tr class="summary-row">
                            <td colspan="3" class="text-right">Subtotal:</td>
                            <td class="text-right">S/ {{ number_format($subtotal, 2) }}</td>
                        </tr>
                        
                        <!-- IGV -->
                        <tr class="summary-row">
                            <td colspan="3" class="text-right">IGV (18%):</td>
                            <td class="text-right">S/ {{ number_format($igvTotal, 2) }}</td>
                        </tr>
                        
                        <!-- Costo de envío -->
                        @php
                            $costoEnvio = 0;
                            if(isset($pedido['costo_envio'])) {
                                $costoEnvio = $pedido['costo_envio'];
                            }
                            
                            // Calcular IGV del envío si aplica
                            $envioSubtotal = $costoEnvio / 1.18;
                            $envioIgv = $costoEnvio - $envioSubtotal;
                        @endphp
                        
                        <tr class="summary-row">
                            <td colspan="3" class="text-right">Costo de Envío:</td>
                            <td class="text-right">S/ {{ number_format($costoEnvio, 2) }}</td>
                        </tr>
                        
                        @if($costoEnvio > 0)
                        <tr>
                            <td colspan="3" class="text-right"><em>Incluye IGV (18%): S/ {{ number_format($envioIgv, 2) }}</em></td>
                            <td></td>
                        </tr>
                        @endif
                        
                        <!-- Total -->
                        <tr class="total-row">
                            <td colspan="3" class="text-right">Total:</td>
                            <td class="text-right">S/ {{ number_format($subtotal + $igvTotal + $costoEnvio, 2) }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            @endif

            @if($pedido['radio_metodo_pago'] == 3)
            <div class="section">
                <h2 class="section-title">💳 Instrucciones de Pago</h2>
                <p>Por favor realiza la transferencia a nuestra cuenta bancaria:</p>
                
                <div class="payment-info">
                    <div class="bank-details">
                        <div class="bank-item">
                            <div class="info-label">Banco</div>
                            <div class="info-value">Banco BCP</div>
                        </div>
                        <div class="bank-item">
                            <div class="info-label">Cuenta Soles</div>
                            <div class="info-value">193-2440178-0-61</div>
                        </div>
                        <div class="bank-item">
                            <div class="info-label">CCI</div>
                            <div class="info-value">002-193-002440178-0-61-14</div>
                        </div>
                        <div class="bank-item">
                            <div class="info-label">Titular</div>
                            <div class="info-value">Capre Perú</div>
                        </div>
                        <div class="bank-item">
                            <div class="info-label">RUC</div>
                            <div class="info-value">20602470882</div>
                        </div>
                    </div>
                </div>
                
                <p style="margin-top: 20px;">Una vez realizado el pago, puedes subir tu comprobante registrándote en la web de <a href="https://capre.pe">capre.pe</a></p>
            </div>
            @endif
        </div>

        <div class="footer">
            <p>Si tienes alguna pregunta sobre tu pedido, no dudes en contactarnos</p>
            
            <div class="contact-info">
                <p>Email: <a href="mailto:ventas@capre.pe">ventas@capre.pe</a> | Teléfono: <a href="tel:+51901649384">+51 901 649 384</a></p>
            </div>
            
            <div class="social-links">
                <a href="#" title="Síguenos en Facebook">Facebook</a> • 
                <a href="#" title="Síguenos en Instagram">Instagram</a> • 
                <a href="#" title="Visita nuestro sitio web">Web</a>
            </div>
            
            <p>&copy; {{ date('Y') }} Capre Perú. Todos los derechos reservados.</p>
        </div>
    </div>
</body>
</html>