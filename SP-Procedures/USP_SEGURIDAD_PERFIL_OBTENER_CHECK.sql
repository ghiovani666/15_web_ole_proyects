DROP  PROCEDURE IF EXISTS USP_SEGURIDAD_PERFIL_OBTENER_CHECK;
 
DELIMITER$$
CREATE PROCEDURE USP_SEGURIDAD_PERFIL_OBTENER_CHECK(
IN id_usuario_ 					INT
)
BEGIN
		 
		SELECT 
				ROW_NUMBER() OVER (ORDER BY DM.id_perfil) AS RowIndex
				,DM.id_perfil
				,DM.nombre
				,DM.created_at
				,DM.Activo
		FROM seguridad_perfil DM WHERE DM.id_perfil NOT IN ( SELECT  SP.id_perfil FROM seguridad_perfil SP INNER JOIN seguridad_perfil_users SPU ON SP.id_perfil=SPU.id_perfil	WHERE  SPU.id_usuario = id_usuario_);
						
END$$

DELIMITER;


