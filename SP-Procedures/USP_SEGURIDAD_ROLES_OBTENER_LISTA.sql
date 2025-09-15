

DROP  PROCEDURE IF EXISTS USP_SEGURIDAD_ROLES_OBTENER_LISTA;
 
DELIMITER$$
CREATE PROCEDURE USP_SEGURIDAD_ROLES_OBTENER_LISTA(
IN id_perfil_ 					INT
)
BEGIN
	SELECT
			ROW_NUMBER() OVER (ORDER BY SP.id_roles ) AS RowIndex
		, SP.id_roles
		, SPU.id_roles_perfil
		, SP.nombre
		, SP.created_at
		, SP.Activo

		FROM
		seguridad_roles SP 
		INNER JOIN seguridad_roles_perfil SPU ON SP.id_roles=SPU.id_roles	
		WHERE  SPU.id_perfil = id_perfil_; 
						
END$$

DELIMITER;


