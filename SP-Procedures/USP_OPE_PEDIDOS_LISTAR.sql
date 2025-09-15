DROP PROCEDURE IF EXISTS USP_OPE_PEDIDOS_LISTAR;

DELIMITER$$
CREATE PROCEDURE USP_OPE_PEDIDOS_LISTAR(
-- IN page 			 INT, 
-- IN page_size 	 INT,
-- IN id_cliente_ INT
)
BEGIN

		SELECT
						ROW_NUMBER() OVER (ORDER BY AE.id_pedido) AS RowIndex
					, AE.id_pedido
					, AE.created_at
					, AE.codigo_pedido
					-- , CONCAT(AC.nombre,' ',AC.apellido) AS cliente_nombre
					, CASE WHEN AC.nombre IS NULL THEN US.`name` ELSE  CONCAT(AC.nombre,' ',AC.apellido) END  AS cliente_nombre
					-- , CONCAT(AE.direccion_envio_nombre,' ',AE.direccion_envio_apellido) AS envio_nombre
					, AE.direccion_envio_ubicacion
					, SUM(OPP.pro_cantidad) AS pro_cantidad
					, SUM(OPP.pro_precio*OPP.pro_cantidad) AS pro_total
					
					/*
					, AE.id_cliente
					, AE.metodo_pago
					, AE.metodo_envio
					, AE.direccion_envio_correo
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
				 , OPP.pro_url_imagen
				 */
					
			FROM  ope_pedidos AE 
			INNER JOIN ope_pedidos_producto  OPP ON AE.id_pedido= OPP.id_pedido
			INNER JOIN administracion_cliente  AC ON AE.id_cliente= AC.id_cliente
			LEFT JOIN users  US ON AC.id_usuario= US.id
			-- WHERE AE.estado=5
			GROUP BY AE.id_pedido ORDER BY AE.id_pedido  DESC;
		
 
END$$

CALL USP_OPE_PEDIDOS_LISTAR