DROP PROCEDURE IF EXISTS USP_ADMINISTRACION_PRODUCTO_CATEGORIA_SUB_LISTAR_OBTENER;

DELIMITER$$
CREATE PROCEDURE `USP_ADMINISTRACION_PRODUCTO_CATEGORIA_SUB_LISTAR_OBTENER`(
IN id_producto_categoria_ INT
)
BEGIN
			 
	  SELECT
					 ROW_NUMBER() OVER (ORDER BY AE.id_producto_categoria_sub) AS RowIndex
				 , AE.id_producto_categoria_sub
				 , AE.id_producto_categoria
				 , AE.nombre
				 , AE.created_at
				 , AE.Activo
 
					
		FROM  administracion_producto_categoria_sub AE 
		WHERE  AE.id_producto_categoria = id_producto_categoria_
		ORDER BY AE.id_producto_categoria_sub DESC;
						
END$$

CALL USP_ADMINISTRACION_PRODUCTO_CATEGORIA_SUB_LISTAR_OBTENER(1);

