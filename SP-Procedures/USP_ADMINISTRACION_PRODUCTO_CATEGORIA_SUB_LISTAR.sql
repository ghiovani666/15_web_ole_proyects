DROP PROCEDURE IF EXISTS USP_ADMINISTRACION_PRODUCTO_CATEGORIA_SUB_LISTAR;

DELIMITER$$
CREATE PROCEDURE `USP_ADMINISTRACION_PRODUCTO_CATEGORIA_SUB_LISTAR`()
BEGIN
			 
	  SELECT
					 ROW_NUMBER() OVER (ORDER BY AE.id_producto_categoria_sub) AS RowIndex
				 , AE.id_producto_categoria_sub
				 , AE.id_producto_categoria
				 , AE.nombre
				 , AE.created_at
				 , AE.Activo
 
					
		FROM  administracion_producto_categoria_sub AE ORDER BY AE.id_producto_categoria_sub DESC;
						
END$$

CALL USP_ADMINISTRACION_PRODUCTO_CATEGORIA_SUB_LISTAR;

