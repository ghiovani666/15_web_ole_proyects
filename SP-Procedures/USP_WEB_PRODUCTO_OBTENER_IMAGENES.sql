


DROP PROCEDURE IF EXISTS USP_WEB_PRODUCTO_OBTENER_IMAGENES;

DELIMITER$$
CREATE PROCEDURE `USP_WEB_PRODUCTO_OBTENER_IMAGENES`(
IN id_producto_ 			VARCHAR(255)
)
BEGIN
			/* 
		WITH listaImagenes AS (
		SELECT * FROM administracion_producto_imagen 
		)
		*/
	  SELECT
					 ROW_NUMBER() OVER (ORDER BY API.id_producto_imagen) AS RowIndex
					 
					 #===== IMAGEN SECUNDARIO =========
					 , API.id_producto_imagen
					 , API.descripcion 				AS img_descripcion
					 , API.titulo 						AS img_titulo
					 , API.precio 						AS img_precio
					 , API.stock 							AS img_stock
					 , API.url_imagen 				AS img_url_imagen
					 , API.codigo_producto 		AS img_codigo_producto
					 , API.numero_estrellas 		AS img_numero_estrellas
			 
					
		FROM    administracion_producto_imagen API 
		WHERE API.id_producto=id_producto_
		ORDER BY API.id_producto_imagen DESC;
						
END$$

CALL USP_WEB_PRODUCTO_OBTENER_IMAGENES(53)