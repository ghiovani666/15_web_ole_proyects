DROP PROCEDURE IF EXISTS USP_ADMINISTRACION_PRODUCTO_CATEGORIA_LISTAR;

DELIMITER$$
CREATE PROCEDURE `USP_ADMINISTRACION_PRODUCTO_CATEGORIA_LISTAR`()
BEGIN
			 
	  SELECT
					 ROW_NUMBER() OVER (ORDER BY AE.id_producto_categoria) AS RowIndex
				 , AE.id_producto_categoria
				 , AE.nombre
				 , AE.created_at
				 , AE.Activo
 
					
		FROM  administracion_producto_categoria AE ORDER BY AE.id_producto_categoria DESC;
						
END$$

CALL USP_ADMINISTRACION_PRODUCTO_CATEGORIA_LISTAR;

