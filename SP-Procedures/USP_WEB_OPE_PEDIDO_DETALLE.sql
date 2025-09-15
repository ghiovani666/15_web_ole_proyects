


DROP PROCEDURE IF EXISTS USP_WEB_OPE_PEDIDO_DETALLE;

DELIMITER$$
CREATE PROCEDURE `USP_WEB_OPE_PEDIDO_DETALLE`(
IN id_pedido_ 					INT,
IN id_producto_ 		VARCHAR(255)
)
BEGIN
			 
	  SELECT
					 ROW_NUMBER() OVER (ORDER BY AE.id_pedido_producto) AS RowIndex
				 , AE.id_pedido_producto
				 , AE.pro_nombre
				 , AE.pro_descripcion
				 , AE.pro_precio
				 , AE.pro_cantidad
				 , AE.pro_url_imagen
				 , AE.created_at

		FROM  ope_pedidos_producto AE	WHERE AE.id_producto=id_producto_ AND AE.id_pedido=id_pedido_
		ORDER BY AE.id_producto DESC;
						
END$$

CALL USP_WEB_OPE_PEDIDO_DETALLE(6,10)