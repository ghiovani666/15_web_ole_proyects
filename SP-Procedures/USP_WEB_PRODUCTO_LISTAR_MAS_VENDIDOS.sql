DROP PROCEDURE IF EXISTS USP_WEB_PRODUCTO_LISTAR_MAS_VENDIDOS;

DELIMITER$$
CREATE PROCEDURE `USP_WEB_PRODUCTO_LISTAR_MAS_VENDIDOS`()
BEGIN
		 			
		WITH listaImagenes AS (
		SELECT * FROM administracion_producto_imagen 
		-- WHERE imagen_principal=1
		)
	  SELECT
					 ROW_NUMBER() OVER (ORDER BY AE.id_producto) AS RowIndex
					,AE.id_producto
				 , AE.nombre AS titulo
				 , AE.descripcion
				 , AE.precio
				 , AE.stock
				 , AE.corte_tiempo_promocion

				 , AE.created_at
				 , AE.Activo
				 , APC.nombre AS nombre_categoria
				 , AE.url_imagen
				 , WF.id_usuario
				 , WF.id_favorito
				 , API.estado_mas_vendido
 ,CASE WHEN AE.numero_estrellas IS NULL OR AE.numero_estrellas ='null' THEN 0 ELSE AE.numero_estrellas END AS  numero_estrellas
					
		FROM  administracion_producto AE 
		INNER JOIN administracion_producto_categoria APC ON AE.id_producto_categoria=APC.id_producto_categoria
		LEFT JOIN listaImagenes API ON AE.id_producto=API.id_producto
		LEFT JOIN web_favoritos	 WF ON AE.id_producto=WF.id_producto
		WHERE  AE.id_producto_tipo = 1 -- 1. Indica Lo mas vendidos
		ORDER BY AE.id_producto ASC;
						
END$$

CALL USP_WEB_PRODUCTO_LISTAR_MAS_VENDIDOS();