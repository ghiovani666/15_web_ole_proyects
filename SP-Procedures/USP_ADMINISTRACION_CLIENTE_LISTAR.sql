DROP PROCEDURE IF EXISTS USP_ADMINISTRACION_CLIENTE_LISTAR;

DELIMITER$$
CREATE PROCEDURE `USP_ADMINISTRACION_CLIENTE_LISTAR`()
BEGIN
			 
	  SELECT
				 ROW_NUMBER() OVER (ORDER BY AE.id_cliente) AS RowIndex
					,AE.id_cliente
					-- ,CONCAT(AE.nombre,' ',AE.apellido) AS nombre
				 , AE.nombre
				 , AE.apellido
				 , AE.telefono
				 , AE.email
				 , AE.direccion
				 , AE.ruc
				 , AE.razon_social
				 , AE.created_at
				 , AE.Activo
 
					
		FROM  administracion_cliente AE ORDER BY AE.id_cliente DESC;
						
END$$

CALL USP_ADMINISTRACION_CLIENTE_LISTAR;

 

