DROP PROCEDURE IF EXISTS USP_WEB_OFERTAS_GESTION_COSTO_ENVIOS;

DELIMITER$$
-- Procedimiento para administrar costos de envío
CREATE PROCEDURE USP_WEB_OFERTAS_GESTION_COSTO_ENVIOS(
    IN p_accion VARCHAR(10),
    IN p_id INT,
    IN p_distrito VARCHAR(100),
    IN p_costo_base DECIMAL(10,2),
    IN p_costo_por_kg DECIMAL(10,2),
    IN p_monto_minimo_envio_gratis DECIMAL(10,2),
    IN p_activo TINYINT
)
BEGIN
    IF p_accion = 'INSERT' THEN
        INSERT INTO oferta_costo_envios (distrito, costo_base, costo_por_kg, monto_minimo_envio_gratis, activo)
        VALUES (p_distrito, p_costo_base, p_costo_por_kg, p_monto_minimo_envio_gratis, p_activo);
    ELSEIF p_accion = 'UPDATE' THEN
        UPDATE oferta_costo_envios 
        SET distrito = p_distrito,
            costo_base = p_costo_base,
            costo_por_kg = p_costo_por_kg,
            monto_minimo_envio_gratis = p_monto_minimo_envio_gratis,
            activo = p_activo
        WHERE id = p_id;
    ELSEIF p_accion = 'DELETE' THEN
        DELETE FROM oferta_costo_envios WHERE id = p_id;
    END IF;
END$$