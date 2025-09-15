DROP PROCEDURE IF EXISTS USP_WEB_BANNERS_POPULARES_GESTION;

DELIMITER$$
-- Procedimiento para gestionar banners populares
CREATE PROCEDURE USP_WEB_BANNERS_POPULARES_GESTION(
    IN p_accion VARCHAR(10),
    IN p_id_banner INT,
    IN p_titulo_principal VARCHAR(100),
    IN p_titulo_secundario VARCHAR(100),
		
    IN p_texto_descuento VARCHAR(50),
    IN p_precio_desde DECIMAL(10,2),
    IN p_url_imagen VARCHAR(255),
    IN p_orden INT,
    IN p_activo CHAR(1),
		IN p_estilo_css VARCHAR(255),
		IN p_url_direccion LONGTEXT
)
BEGIN
    IF p_accion = 'INSERTAR' THEN
        INSERT INTO web_populares_banners (titulo_principal, titulo_secundario, texto_descuento, precio_desde, url_imagen, orden, activo,estilo_css, created_at,url_direccion)
        VALUES (p_titulo_principal, p_titulo_secundario, p_texto_descuento, p_precio_desde, p_url_imagen, p_orden, p_activo,p_estilo_css, NOW(),p_url_direccion);
        
        SELECT LAST_INSERT_ID() AS id_banner_popular;
    ELSEIF p_accion = 'ACTUALIZAR' THEN
        UPDATE web_populares_banners 
        SET titulo_principal = p_titulo_principal,
            titulo_secundario = p_titulo_secundario,
            texto_descuento = p_texto_descuento,
            precio_desde = p_precio_desde,
            url_imagen = p_url_imagen,
            orden = p_orden,
            activo = p_activo,
						 estilo_css = p_estilo_css,
            updated_at = NOW(),
						url_direccion = p_url_direccion
        WHERE id_banner_popular = p_id_banner;
        
        SELECT p_id_banner AS id_banner_popular;
    ELSEIF p_accion = 'ELIMINAR' THEN
        DELETE FROM web_populares_banners WHERE id_banner_popular = p_id_banner;
        
        SELECT p_id_banner AS id_banner_popular;
    ELSEIF p_accion = 'LISTAR' THEN
        SELECT * FROM web_populares_banners ORDER BY orden ASC;
    ELSEIF p_accion = 'OBTENER' THEN
        SELECT * FROM web_populares_banners WHERE id_banner_popular = p_id_banner;
    END IF;
END$$