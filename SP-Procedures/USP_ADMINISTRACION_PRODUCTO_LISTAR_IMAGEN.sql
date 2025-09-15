DROP PROCEDURE IF EXISTS USP_ADMINISTRACION_PRODUCTO_LISTAR_IMAGEN;

DELIMITER$$
CREATE PROCEDURE `USP_ADMINISTRACION_PRODUCTO_LISTAR_IMAGEN`(IN id_producto_ 	INT)
BEGIN
			 
	  SELECT
					 ROW_NUMBER() OVER (ORDER BY AE.id_producto_imagen) AS RowIndex
				 , AE.id_producto_imagen
				 , AE.id_producto
				 , AE.url_imagen
				 , AE.orden
				 , AE.Activo
				 
				 , AE.precio
				 , AE.titulo
				 , AE.descripcion
				 , AE.stock
 
		FROM  administracion_producto_imagen AE  WHERE AE.id_producto=id_producto_ ORDER BY AE.orden ASC;
		-- INNER JOIN administracion_producto AP ON AE.id_producto=AP.id_producto
		
						
END$$

CALL USP_ADMINISTRACION_PRODUCTO_LISTAR_IMAGEN(53);

