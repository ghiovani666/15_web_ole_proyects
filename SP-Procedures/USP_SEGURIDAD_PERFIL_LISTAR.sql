DROP  PROCEDURE IF EXISTS USP_SEGURIDAD_PERFIL_LISTAR;
 
DELIMITER$$
CREATE PROCEDURE USP_SEGURIDAD_PERFIL_LISTAR()
BEGIN
		 
		SELECT 
				ROW_NUMBER() OVER (ORDER BY DM.id_perfil) AS RowIndex
				,DM.id_perfil
				,DM.nombre
				,DM.created_at
				,DM.Activo
		FROM seguridad_perfil DM;
						
END$$

DELIMITER;


