DROP PROCEDURE IF EXISTS USP_WEB_CATEGORIAS_POPULARES_GESTION;

DELIMITER$$
CREATE PROCEDURE USP_WEB_CATEGORIAS_POPULARES_GESTION(
    IN p_accion VARCHAR(10),
    IN p_id_categoria INT,
    IN p_nombre_categoria VARCHAR(100),
    IN p_url_imagen VARCHAR(255),
    IN p_orden INT,
    IN p_activo CHAR(1),
		IN p_url_direccion LONGTEXT
)
BEGIN
    IF p_accion = 'INSERTAR' THEN
        INSERT INTO web_populares_catgorias (nombre_categoria, url_imagen, orden, activo, created_at,url_direccion)
        VALUES (p_nombre_categoria, p_url_imagen, p_orden, p_activo, NOW(),p_url_direccion);
        
        SELECT LAST_INSERT_ID() AS id_categoria_popular;
    ELSEIF p_accion = 'ACTUALIZAR' THEN
        UPDATE web_populares_catgorias 
        SET nombre_categoria = p_nombre_categoria,
            url_imagen = p_url_imagen,
            orden = p_orden,
            activo = p_activo,
            updated_at = NOW(),
						url_direccion = p_url_direccion
        WHERE id_categoria_popular = p_id_categoria;
        
        SELECT p_id_categoria AS id_categoria_popular;
    ELSEIF p_accion = 'ELIMINAR' THEN
        DELETE FROM web_populares_catgorias WHERE id_categoria_popular = p_id_categoria;
        
        SELECT p_id_categoria AS id_categoria_popular;
    ELSEIF p_accion = 'LISTAR' THEN
        SELECT * FROM web_populares_catgorias ORDER BY orden ASC;
    ELSEIF p_accion = 'OBTENER' THEN
        SELECT * FROM web_populares_catgorias WHERE id_categoria_popular = p_id_categoria;
    END IF;
END$$

-- CALL USP_WEB_OPE_PEDIDOS_CREAR_VALIDAR_CODIGO