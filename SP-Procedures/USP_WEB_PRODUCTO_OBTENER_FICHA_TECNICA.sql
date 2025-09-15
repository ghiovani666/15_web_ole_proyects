


DROP PROCEDURE IF EXISTS USP_WEB_PRODUCTO_OBTENER_FICHA_TECNICA;

DELIMITER$$
CREATE PROCEDURE `USP_WEB_PRODUCTO_OBTENER_FICHA_TECNICA`(
IN id_producto_ 			VARCHAR(255)
)
BEGIN

	  SELECT
					 ROW_NUMBER() OVER (ORDER BY AE.id_producto) AS RowIndex
					,AE.id_producto
				 , AE.titulo
				 , AE.descripcion
				 , AE.Activo
				 , AE.orden
				 
				 , AE.nuevo_caracteristicas
				 , AE.nuevo_titulo
				 , AE.nuevo_descripcion
					
		FROM  administracion_producto_ficha_tecnica AE 
		WHERE AE.id_producto=id_producto_
		ORDER BY AE.orden ASC;
						
END$$

CALL USP_WEB_PRODUCTO_OBTENER_FICHA_TECNICA(35)