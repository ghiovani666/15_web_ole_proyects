DROP  PROCEDURE IF EXISTS USP_ADMINISTRACION_PRODUCTO_CREAR_IMAGEN;

CREATE PROCEDURE `USP_ADMINISTRACION_PRODUCTO_CREAR_IMAGEN`(
IN id_producto_ 					VARCHAR(255),
IN url_imagen_ 						VARCHAR(255),
IN Activo_ 								CHAR(1),

IN titulo_ 								VARCHAR(255),
IN precio_ 								VARCHAR(255),
IN descripcion_ 					TEXT,
IN codigo_producto_ 			VARCHAR(255),
IN stock_ 								VARCHAR(255),
IN precio_old_ 						VARCHAR(255),
IN peso_kilogramo_ 				VARCHAR(255),
IN corte_tiempo_promocion_ 				VARCHAR(255),
IN numero_estrellas_ 		  VARCHAR(255),
IN precio_yape_ 								VARCHAR(255)
)
BEGIN

DECLARE next_order_number INT;

 SELECT COUNT(*) + 1 INTO next_order_number FROM administracion_producto_imagen WHERE id_producto=id_producto_;
 
 INSERT INTO `administracion_producto_imagen`( `id_producto`, `url_imagen`, `orden`, `Activo`, `created_at`,titulo,precio,descripcion,codigo_producto,stock,precio_old,peso_kilogramo,numero_estrellas,corte_tiempo_promocion,precio_yape) 
 VALUES (id_producto_, url_imagen_,next_order_number, Activo_,NOW(),titulo_,precio_,descripcion_,codigo_producto_,stock_,precio_old_,peso_kilogramo_,numero_estrellas_,corte_tiempo_promocion_,precio_yape_);
		
END