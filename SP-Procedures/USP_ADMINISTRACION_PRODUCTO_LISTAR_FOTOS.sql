DROP PROCEDURE IF EXISTS USP_ADMINISTRACION_PRODUCTO_LISTAR_FOTOS;

DELIMITER$$
CREATE PROCEDURE `USP_ADMINISTRACION_PRODUCTO_LISTAR_FOTOS`(
IN id_producto_ 	INT
)
BEGIN
			 
	  SELECT
					 ROW_NUMBER() OVER (ORDER BY AE.id_producto_foto) AS RowIndex
				 , AE.id_producto_foto
				 , AE.id_producto
				 , AE.url_imagen
				 , AE.orden
 
		FROM  administracion_producto_fotos AE  WHERE AE.id_producto=id_producto_ ORDER BY AE.orden ASC;
		
						
END$$