DROP PROCEDURE IF EXISTS USP_WEB_OFERTAS_GESTION_PRECIOS_PESO;

DELIMITER $$
-- Procedimiento para administrar precios por peso
CREATE PROCEDURE USP_WEB_OFERTAS_GESTION_PRECIOS_PESO(
    IN p_accion VARCHAR(10),
    IN p_id INT,
    IN p_rango_min DECIMAL(10,3),
    IN p_rango_max DECIMAL(10,3),
    IN p_precio DECIMAL(10,2),
    IN p_activo VARCHAR(11), -- 6
    -- Nuevos campos agregados
    IN p_pago_contra_entrega  VARCHAR(11),
    IN p_hora_regresiva VARCHAR(255),
		
    IN p_hora_regresiva_descripcion VARCHAR(255),
    IN p_paqueta_medidas VARCHAR(255),
    IN p_paquete_dimencion VARCHAR(255),
    IN p_address_id_departamento VARCHAR(255),
    IN p_address_id_provincia VARCHAR(255),
		
    IN p_address_ubigueo VARCHAR(255),
    IN p_address_departamento VARCHAR(255),
    IN p_address_provincia VARCHAR(255),
    IN p_address_distrito VARCHAR(255),
    IN p_address_direccion VARCHAR(255)
)
BEGIN
    IF p_accion = 'INSERT' THEN
        INSERT INTO oferta_precios_peso (
            rango_min,
            rango_max,
            precio,
            Activo,
            pago_contra_entrega,
            hora_regresiva,
            hora_regresiva_descripcion,
            paqueta_medidas,
            paquete_dimencion,
            address_id_departamento,
            address_id_provincia,
            address_ubigueo,
            address_departamento,
            address_provincia,
            address_distrito,
            address_direccion
        )
        VALUES (
            p_rango_min,
            p_rango_max,
            p_precio,
            p_activo,
            p_pago_contra_entrega,
            p_hora_regresiva,
            p_hora_regresiva_descripcion,
            p_paqueta_medidas,
            p_paquete_dimencion,
            p_address_id_departamento,
            p_address_id_provincia,
            p_address_ubigueo,
            p_address_departamento,
            p_address_provincia,
            p_address_distrito,
            p_address_direccion
        );
    ELSEIF p_accion = 'UPDATE' THEN
        UPDATE oferta_precios_peso
        SET
            rango_min = p_rango_min,
            rango_max = p_rango_max,
            precio = p_precio,
            Activo = p_activo,
            -- Nuevos campos para actualizar
            pago_contra_entrega = p_pago_contra_entrega,
            hora_regresiva = p_hora_regresiva,
            hora_regresiva_descripcion = p_hora_regresiva_descripcion,
            paqueta_medidas = p_paqueta_medidas,
            paquete_dimencion = p_paquete_dimencion,
            address_id_departamento = p_address_id_departamento,
            address_id_provincia = p_address_id_provincia,
            address_ubigueo = p_address_ubigueo,
            address_departamento = p_address_departamento,
            address_provincia = p_address_provincia,
            address_distrito = p_address_distrito,
            address_direccion = p_address_direccion
        WHERE id_precio_peso = p_id;
    ELSEIF p_accion = 'DELETE' THEN
        UPDATE oferta_precios_peso SET  deleted_at = NOW() WHERE id_precio_peso = p_id;
    END IF;
END$$
DELIMITER ;