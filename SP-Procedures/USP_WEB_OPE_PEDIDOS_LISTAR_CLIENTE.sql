DROP PROCEDURE IF EXISTS USP_WEB_OPE_PEDIDOS_LISTAR_CLIENTE;

DELIMITER$$
CREATE PROCEDURE USP_WEB_OPE_PEDIDOS_LISTAR_CLIENTE(
IN page 			 INT, 
IN page_size 	 INT,
IN id_cliente_ INT
)
BEGIN
		 
		DECLARE offset_ INT;
	  SET offset_ = (page - 1) * page_size;
				
		SELECT
					 ROW_NUMBER() OVER (ORDER BY AE.id_pedido) AS RowIndex
					, AE.id_pedido
					, AE.codigo_pedido
					, AE.id_cliente
					, AE.metodo_pago
					, AE.metodo_envio
					, AE.direccion_envio_nombre
					, AE.direccion_envio_apellido
					, AE.direccion_envio_correo
					, AE.direccion_envio_ubicacion
					, AE.direccion_envio_dni
					, AE.direccion_envio_ruc
					, AE.direccion_envio_pais
					, AE.direccion_envio_ciudad
					, AE.direccion_envio_distrito
					, AE.estado
					, AE.created_at
					, AE.updated_at
					, AE.Activo
 
					
			FROM  ope_pedidos AE WHERE AE.id_cliente= id_cliente_

			ORDER BY AE.id_pedido DESC LIMIT page_size OFFSET offset_;
			
 
END$$

CALL USP_WEB_OPE_PEDIDOS_LISTAR_CLIENTE(1,9,0);