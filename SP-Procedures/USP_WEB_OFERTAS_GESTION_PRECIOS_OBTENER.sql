DROP PROCEDURE IF EXISTS USP_WEB_OFERTAS_GESTION_PRECIOS_OBTENER;

DELIMITER $$
CREATE PROCEDURE `USP_WEB_OFERTAS_GESTION_PRECIOS_OBTENER`(
    IN p_id_precio_peso INT
)
BEGIN
    -- Validate input parameter
    IF p_id_precio_peso IS NULL OR p_id_precio_peso <= 0 THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'The offer ID must be a positive value';
    END IF;

    -- Optimized query with JOIN instead of subqueries
    SELECT
        ROW_NUMBER() OVER (ORDER BY AE.id_precio_peso) AS RowIndex,
        AE.id_precio_peso,
        AE.rango_min,
        AE.rango_max,
        AE.precio,
        AE.paqueta_medidas,
        AE.paquete_dimencion,
        AE.pago_contra_entrega,
        AE.hora_regresiva,
        AE.hora_regresiva_descripcion,
        AE.address_departamento,
        AE.address_provincia,
        AE.address_distrito,
        AE.address_direccion,
        AE.address_ubigueo,
        AE.address_id_departamento,
        AE.address_id_provincia,
        AE.Activo,
        AE.created_at,
        AE.updated_at,
        AE.deleted_at
    FROM oferta_precios_peso AE
    WHERE AE.id_precio_peso = p_id_precio_peso;
END$$

DELIMITER ;