DROP PROCEDURE IF EXISTS USP_WEB_PRODUCTO_LISTAR;

DELIMITER$$
CREATE PROCEDURE `USP_WEB_PRODUCTO_LISTAR`()
BEGIN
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
				 , AE.corte_tiempo_promocion
				 , AE.precio_yape
					
				 , AE.created_at
				 , AE.Activo
				 , AE.url_imagen
				 , WF.id_usuario
				 , WF.id_favorito
				 , AE.id_producto_tipo
				 ,CASE WHEN AE.numero_estrellas IS NULL OR AE.numero_estrellas ='null' THEN 0 ELSE AE.numero_estrellas END AS  numero_estrellas
				 -- , API.estado_mas_vendido
 
					
		FROM  administracion_producto AE 
		-- LEFT JOIN administracion_producto_imagen API ON AE.id_producto=API.id_producto
		LEFT JOIN web_favoritos	 WF ON AE.id_producto=WF.id_producto
		WHERE  AE.id_producto_tipo = 2 -- 1. Indica Nuestros productos
		ORDER BY AE.id_producto ASC LIMIT 12;
						
END$$

CALL USP_WEB_PRODUCTO_LISTAR();