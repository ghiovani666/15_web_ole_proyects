

DROP  PROCEDURE IF EXISTS USP_SEGURIDAD_PERFIL_OBTENER_LISTA;
 
DELIMITER$$
CREATE PROCEDURE USP_SEGURIDAD_PERFIL_OBTENER_LISTA(
IN id_usuario_ 					INT
)
BEGIN
	SELECT
	ROW_NUMBER() OVER (ORDER BY SP.id_perfil ) AS RowIndex
		, SP.id_perfil
		, SPU.id_perfil_users
		, SP.nombre
		, SP.created_at
		, SP.updated_at
		, SPU.id_usuario
		, SP.Activo

		FROM
		seguridad_perfil SP 
		INNER JOIN seguridad_perfil_users SPU ON SP.id_perfil=SPU.id_perfil	
		WHERE  SPU.id_usuario = id_usuario_; 
						
END$$

DELIMITER;


