DROP  PROCEDURE IF EXISTS USP_ADMINISTRACION_PRODUCTO_CREAR_FOTOS;

DELIMITER$$
CREATE PROCEDURE USP_ADMINISTRACION_PRODUCTO_CREAR_FOTOS(

IN id_producto_ 				VARCHAR(255),
IN url_imagen_ 					VARCHAR(255)
)
BEGIN

DECLARE next_order_number INT;

 SELECT COUNT(*) + 1 INTO next_order_number FROM administracion_producto_fotos WHERE id_producto=id_producto_;
 
 INSERT INTO administracion_producto_fotos( `id_producto`, `url_imagen`, `orden`) 
 VALUES (id_producto_, url_imagen_,next_order_number);
		
END$$

DELIMITER;
