DROP  PROCEDURE IF EXISTS USP_ADMINISTRACION_PRODUCTO_ACTUALIZAR_IMAGEN_ORDEN;

DELIMITER$$
CREATE PROCEDURE USP_ADMINISTRACION_PRODUCTO_ACTUALIZAR_IMAGEN_ORDEN(
IN id_producto_imagen_old 	  INT,
IN orden_old 									INT,
IN id_producto_imagen_new 		INT,
IN orden_new 									INT
)
BEGIN

	UPDATE `administracion_producto_imagen` SET `orden` = orden_old WHERE `id_producto_imagen` = id_producto_imagen_new;
			UPDATE `administracion_producto_imagen` SET `orden` = orden_new WHERE `id_producto_imagen` = id_producto_imagen_old;
			
/*
 DECLARE `_rollback` BOOL DEFAULT 0;
  DECLARE CONTINUE HANDLER FOR SQLEXCEPTION 

 START TRANSACTION;
 
    	UPDATE `administracion_producto_imagen` SET `orden` = orden_old WHERE `id_producto_imagen` = id_producto_imagen_new;
			UPDATE `administracion_producto_imagen` SET `orden` = orden_new WHERE `id_producto_imagen` = id_producto_imagen_old;
	
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'An error occurred';
		
		SET @count1 = 0;
		SET @count2 = 0;
		
		  	UPDATE `administracion_producto_imagen` SET `orden` = orden_old WHERE `id_producto_imagen` = id_producto_imagen_new;
			UPDATE `administracion_producto_imagen` SET `orden` = orden_new WHERE `id_producto_imagen` = id_producto_imagen_old;
			
		-- SELECT * FROM administracion_producto_imagen WHERE `id_producto` =26 AND orden=2;
		SELECT @count2 :=COUNT(orden) FROM administracion_producto_imagen WHERE `id_producto` =26 AND orden=orden_new;
				SELECT @count1 :=COUNT(orden) FROM administracion_producto_imagen WHERE `id_producto` =26 AND orden=orden_old;
		
		IF @count1 > 1 AND @count2 > 1 THEN
			ROLLBACK;
		ELSE
			COMMIT;
		END IF;
	*/
	
END$$

DELIMITER;

-- SELECT *FROM administracion_producto_imagen WHERE `id_producto` =26 AND orden=5

 