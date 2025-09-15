DROP PROCEDURE IF EXISTS USP_OPE_PEDIDOS_OBTENER;

DELIMITER$$
CREATE PROCEDURE USP_OPE_PEDIDOS_OBTENER(
IN id_pedido_ 			 INT
)
BEGIN

		WITH lista_sumario_pedido AS (

			SELECT
			   AE.id_pedido
			 , SUM(OPP.pro_precio*OPP.pro_cantidad) AS pro_subtotal
			 , SUM(OPP.pro_precio*OPP.pro_cantidad) AS pro_total
			 , '0.00' AS pro_descuento
			 , '0.00' AS pro_descuento_cupon
			 , '0.00' AS pro_igv
			 , '0.00' AS pro_igv_sin
			 , '0.00' AS pro_costo_envio
			FROM  ope_pedidos AE 
			INNER JOIN ope_pedidos_producto  OPP ON AE.id_pedido= OPP.id_pedido
			WHERE AE.id_pedido=id_pedido_
			GROUP BY AE.id_pedido
			
		)

		SELECT
					 ROW_NUMBER() OVER (ORDER BY AE.id_pedido) AS RowIndex
				  , AE.id_pedido
				  , OPP.pro_nombre
				  , OPP.pro_precio
				  , OPP.pro_cantidad
				  , OPP.pro_url_imagen
					, AE.created_at
					, AE.codigo_pedido
					, AE.codigo_boleta_o_factura
					, AE.id_cliente
					, AE.metodo_pago
					, AE.metodo_envio
					, CONCAT(AC.nombre,' ',AC.apellido) AS cliente_nombre
					, CONCAT(AE.direccion_envio_nombre,' ',AE.direccion_envio_apellido) AS envio_nombre
					, AE.direccion_envio_correo
					, AE.direccion_envio_ubicacion
					, AE.direccion_envio_dni
					, AE.direccion_envio_ruc
					, AE.direccion_envio_pais
					, AE.direccion_envio_ciudad
					, AE.direccion_envio_distrito
					, AE.estado
					, AE.devolucion
					

					, AE.subido_comprobante_url
					, AE.subido_comprobante_estatus
					, AE.subido_comprobante_fecha
					, AE.comprobante_conforme
					
					,SP.*
					 				
			FROM  ope_pedidos AE 
			INNER JOIN ope_pedidos_producto  OPP ON AE.id_pedido= OPP.id_pedido
			LEFT JOIN administracion_cliente  AC ON AE.id_cliente= AC.id_cliente
			LEFT JOIN users  US ON AC.id_cliente= US.id
			LEFT JOIN lista_sumario_pedido SP ON AE.id_pedido= SP.id_pedido
			
			WHERE AE.id_pedido=id_pedido_
			ORDER BY AE.id_pedido  DESC;
 
END$$

CALL USP_OPE_PEDIDOS_OBTENER(15)

/*

		SELECT
					 ROW_NUMBER() OVER (ORDER BY AE.id_pedido) AS RowIndex
					, AE.id_pedido
					, AE.created_at
					, AE.codigo_pedido
					, AE.id_cliente
					, AE.metodo_pago
					, AE.metodo_envio
					, CONCAT(AC.nombre,' ',AC.apellido) AS cliente_nombre
					, CONCAT(AE.direccion_envio_nombre,' ',AE.direccion_envio_apellido) AS envio_nombre
					, AE.direccion_envio_correo
					, AE.direccion_envio_ubicacion
					, AE.direccion_envio_dni
					, AE.direccion_envio_ruc
					, AE.direccion_envio_pais
					, AE.direccion_envio_ciudad
					, AE.direccion_envio_distrito
					, AE.estado
					-- , AE.updated_at
					-- , AE.Activo
				 , OPP.id_pedido_producto
				 , OPP.pro_nombre
				 , OPP.pro_descripcion
				 , OPP.pro_precio
				 , OPP.pro_cantidad

				 , OPP.pro_url_imagen
					
			FROM  ope_pedidos AE 
			INNER JOIN ope_pedidos_producto  OPP ON AE.id_pedido= OPP.id_pedido
			INNER JOIN administracion_cliente  AC ON AE.id_cliente= AC.id_cliente
			INNER JOIN users  US ON AC.id_cliente= US.id
			WHERE AE.id_pedido=id_pedido_
			ORDER BY AE.id_pedido  DESC;
			
			*/