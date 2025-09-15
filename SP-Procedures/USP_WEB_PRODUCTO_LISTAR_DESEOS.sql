DROP PROCEDURE IF EXISTS USP_WEB_PRODUCTO_LISTAR_DESEOS;

DELIMITER$$
CREATE PROCEDURE `USP_WEB_PRODUCTO_LISTAR_DESEOS`(
IN id_usuario_ INT
)
BEGIN
    -- Por ahora que sea todos los productos principales
		 	/*		
		WITH listaImagenes AS (
		SELECT * FROM administracion_producto_imagen -- WHERE imagen_principal=1
		)
		*/
	  SELECT
					 ROW_NUMBER() OVER (ORDER BY AE.id_producto) AS RowIndex
					,AE.id_producto
				 , AE.nombre AS titulo
				 , AE.descripcion
				 , AE.precio
				 , AE.stock

				 , AE.created_at
				 , AE.Activo
				 , APC.nombre AS nombre_categoria
				 , AE.url_imagen
				 , WF.id_usuario
				 , WF.id_favorito
 
					
		FROM  administracion_producto AE 
		INNER JOIN administracion_producto_categoria APC ON AE.id_producto_categoria=APC.id_producto_categoria
		-- LEFT JOIN listaImagenes API ON AE.id_producto=API.id_producto
		LEFT JOIN web_favoritos	 WF ON AE.id_producto=WF.id_producto
		WHERE WF.id_usuario= id_usuario_
		ORDER BY AE.id_producto ;
						
END$$

 CALL USP_WEB_PRODUCTO_LISTAR_DESEOS(1);