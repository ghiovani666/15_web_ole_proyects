DROP PROCEDURE IF EXISTS USP_ADMINISTRACION_PERFIL_LISTAR_LOGIN;

DELIMITER$

CREATE PROCEDURE `USP_ADMINISTRACION_PERFIL_LISTAR_LOGIN`(
    IN p_id_usuario INT,
    IN p_id_perfil INT,
    IN p_id_roles INT
)
BEGIN
    -- Propósito: Lista los menús y objetos asociados a un usuario, perfil y rol específicos.
    -- Parámetros:
    --   p_id_usuario: ID del usuario (obligatorio).
    --   p_id_perfil: ID del perfil (opcional, puede ser NULL).
    --   p_id_roles: ID del rol (opcional, puede ser NULL).
    -- Formato de salida: |id_menu_id_objeto1,id_objeto2,...|-|id_menu_id_objetoA,id_objetoB,...|

    DECLARE v_clausula_where TEXT DEFAULT '';
    DECLARE EXIT HANDLER FOR SQLEXCEPTION 
    BEGIN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Error al ejecutar la consulta dinámica';
    END;

    -- Validar que p_id_usuario no sea NULL
    IF p_id_usuario IS NULL THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'El parámetro p_id_usuario no puede ser NULL';
    END IF;

    -- Construir cláusula WHERE dinámica
    IF p_id_perfil IS NOT NULL AND p_id_roles IS NOT NULL THEN
        SET v_clausula_where = CONCAT('AND SP.id_perfil = ', QUOTE(p_id_perfil), ' AND SRP.id_roles = ', QUOTE(p_id_roles));
    END IF;

    -- Construir la consulta SQL dinámica
    SET @sql = CONCAT('
        WITH perfil AS (
            SELECT
                SPU.id_usuario,
                U.name AS nombre_usuario,
                U.email,
                SP.nombre AS nombre_perfil,
                SP.id_perfil,
                SRP.id_roles,
                SM.id_menu,
                SM.IdObjeto AS id_objetos
            FROM users U
            INNER JOIN seguridad_perfil_users SPU ON U.id = SPU.id_usuario
            INNER JOIN seguridad_perfil SP ON SPU.id_perfil = SP.id_perfil
            INNER JOIN seguridad_roles_perfil SRP ON SPU.id_perfil = SRP.id_perfil
            INNER JOIN seguridad_roles_menu SRM ON SRP.id_roles = SRM.id_roles
            INNER JOIN datatreeview SM ON SRM.id_menu = SM.IdMenu
            WHERE
                SPU.id_usuario = ', QUOTE(p_id_usuario), '
                AND SM.IdObjeto IS NOT NULL
                ', v_clausula_where, '
            ORDER BY
                SP.id_perfil ASC
        ),
        resultado AS (
            SELECT
                id_usuario,
                nombre_usuario,
                email,
                nombre_perfil,
                id_perfil,
                id_roles,
                CONCAT(''|'', id_menu, ''_'', GROUP_CONCAT(DISTINCT id_objetos ORDER BY id_objetos ASC SEPARATOR '',''), ''|'') AS permisos
            FROM perfil
            GROUP BY
                id_usuario,
                nombre_usuario,
                email,
                nombre_perfil,
                id_perfil,
                id_roles,
                id_menu
        )
        SELECT
            id_usuario,
            nombre_usuario,
            email,
            nombre_perfil,
            id_perfil,
            id_roles,
            GROUP_CONCAT(DISTINCT permisos ORDER BY permisos ASC SEPARATOR ''-'') AS menu_objetos
        FROM resultado
        GROUP BY
            id_usuario,
            nombre_usuario,
            email,
            nombre_perfil,
            id_perfil,
            id_roles;
    ');

    -- Ejecutar la consulta dinámica
    PREPARE stmt FROM @sql;
    EXECUTE stmt;
    DEALLOCATE PREPARE stmt;

END $$

DELIMITER ;

-- Ejemplo de llamada:
CALL USP_ADMINISTRACION_PERFIL_LISTAR_LOGIN(1, 1, 1)