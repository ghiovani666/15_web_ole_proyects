DROP PROCEDURE IF EXISTS USP_WEB_PRODUCTO_OBTENER;

DELIMITER$$
CREATE PROCEDURE `USP_WEB_PRODUCTO_OBTENER`(
IN id_producto_ 			VARCHAR(255)
)
BEGIN
		SELECT
			#===== IMAGEN PRINCIPAL =========
		   AE.id_producto
		 , AE.nombre AS titulo
		 , AE.descripcion
		 , AE.precio
		 , AE.stock
		 , AE.url_imagen
		 , AE.codigo_producto
		 , AE.precio_old
		 , AE.corte_tiempo_promocion
		 , AE.precio_yape
				 
		 , AE.peso_kilogramo
		 , AE.paqueta_medidas
		 , AE.paquete_dimencion

		 ,CASE WHEN AE.numero_estrellas IS NULL OR AE.numero_estrellas ='null' THEN 0 ELSE AE.numero_estrellas END AS  numero_estrellas

	FROM  administracion_producto AE 
	LEFT JOIN administracion_producto_categoria APC ON AE.id_producto_categoria=APC.id_producto_categoria
	WHERE AE.id_producto=id_producto_
	-- LEFT JOIN administracion_producto_fotos API ON AE.id_producto=API.id_producto
-- LEFT JOIN administracion_producto_fotos APF ON AE.id_producto=APF.id_producto
		UNION
	SELECT	'' , '', '', '', '', IM.url_imagen, '',"",0, '', '', '', '', ''
	FROM  administracion_producto_fotos IM
		WHERE IM.id_producto=id_producto_;
		
		END$$

CALL USP_WEB_PRODUCTO_OBTENER(27)

-- SELECT*from administracion_producto


	 