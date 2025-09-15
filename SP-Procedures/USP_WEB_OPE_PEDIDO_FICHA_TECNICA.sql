
DROP PROCEDURE IF EXISTS USP_WEB_OPE_PEDIDO_FICHA_TECNICA;

DELIMITER$$
CREATE PROCEDURE `USP_WEB_OPE_PEDIDO_FICHA_TECNICA`(
IN id_pedido_ 			INT,
IN id_producto_ 		INT
)
BEGIN

	  SELECT
					 ROW_NUMBER() OVER (ORDER BY AE.id_producto) AS RowIndex
					,AE.id_producto
				 , AE.titulo
				 , AE.descripcion
				 , AE.orden
					
		FROM  ope_pedidos_ficha_tecnica AE 
		WHERE AE.id_producto=id_producto_ AND AE.id_pedido=id_pedido_
		ORDER BY AE.orden ASC;
						
END$$

CALL USP_WEB_OPE_PEDIDO_FICHA_TECNICA(3,34)