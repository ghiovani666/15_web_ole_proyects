DROP  PROCEDURE IF EXISTS USP_SEGURIDAD_ROLES_OBTENER_CHECK;
 
DELIMITER$$
CREATE PROCEDURE USP_SEGURIDAD_ROLES_OBTENER_CHECK(
IN id_perfil_ 					INT
)
BEGIN
		 
		SELECT 
				ROW_NUMBER() OVER (ORDER BY DM.id_roles) AS RowIndex
				,DM.id_roles
				,DM.nombre
				,DM.created_at
				,DM.Activo
		FROM seguridad_roles DM WHERE DM.id_roles NOT IN ( SELECT  SP.id_roles FROM seguridad_roles_perfil	SP WHERE  SP.id_perfil = id_perfil_);
						
END$$

DELIMITER;


