DROP PROCEDURE IF EXISTS USP_ADMINISTRACION_PRODUCTO_LISTAR;

DELIMITER$$
CREATE PROCEDURE `USP_ADMINISTRACION_PRODUCTO_LISTAR`()
BEGIN
			 
	  SELECT
					 ROW_NUMBER() OVER (ORDER BY AE.id_producto) AS RowIndex
					,AE.id_producto
					,AE.codigo_producto
				 , AE.nombre
				 , AE.descripcion
				 , AE.precio
				 , AE.stock
				 , AE.url_imagen

				 , AE.created_at
				 , AE.Activo
				 ,APC.nombre AS nombre_categoria
 
					
		FROM  administracion_producto AE INNER JOIN administracion_producto_categoria APC ON AE.id_producto_categoria=APC.id_producto_categoria
		
		ORDER BY AE.id_producto DESC;
						
END$$

CALL USP_ADMINISTRACION_PRODUCTO_LISTAR;

