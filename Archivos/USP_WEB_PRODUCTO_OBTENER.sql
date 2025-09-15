


DROP PROCEDURE IF EXISTS USP_WEB_PRODUCTO_OBTENER;

DELIMITER$$
CREATE PROCEDURE `USP_WEB_PRODUCTO_OBTENER`(
IN id_producto_ 			VARCHAR(255)
)
BEGIN
			/* 
		WITH listaImagenes AS (
		SELECT * FROM administracion_producto_imagen 
		)
		*/
	  SELECT
					 ROW_NUMBER() OVER (ORDER BY AE.id_producto) AS RowIndex
					 
					 #===== IMAGEN SECUNDARIO =========
					 , API.id_producto_imagen
					 , API.descripcion 				AS img_descripcion
					 , API.titulo 						AS img_titulo
					 , API.precio 						AS img_precio
					 , API.stock 							AS img_stock
					 , API.url_imagen 				AS img_url_imagen
					 , API.codigo_producto 		AS img_codigo_producto
			 
					
		FROM  administracion_producto AE 
		INNER JOIN administracion_producto_categoria APC ON AE.id_producto_categoria=APC.id_producto_categoria
		LEFT JOIN administracion_producto_imagen API ON AE.id_producto=API.id_producto
		LEFT JOIN administracion_producto_fotos APF ON AE.id_producto=APF.id_producto
		WHERE AE.id_producto=id_producto_
		ORDER BY AE.id_producto DESC;
						
END$$

CALL USP_WEB_PRODUCTO_OBTENER(53)