DROP  PROCEDURE IF EXISTS USP_ADMINISTRACION_EMPLEADO_LISTAR;
 
DELIMITER$$
CREATE PROCEDURE USP_ADMINISTRACION_EMPLEADO_LISTAR()
BEGIN
			 
	  SELECT
				 ROW_NUMBER() OVER (ORDER BY AE.id_empleado) AS RowIndex				
				,AE.id_empleado
				,AE.nombre
				,AE.apellido
				,AE.telefono
				,AE.email
				,AE.direccion
				,AE.dni
				,AE.created_at
				,AE.Activo

		FROM  administracion_empleado AE  ORDER BY AE.id_empleado DESC;
						
END$$

DELIMITER;


CALL USP_ADMINISTRACION_EMPLEADO_LISTAR();


