DROP PROCEDURE IF EXISTS USP_WEB_OPE_ENVIO_DISTRITO;

DELIMITER $$
CREATE PROCEDURE `USP_WEB_OPE_ENVIO_DISTRITO`(
    IN p_address_departamento VARCHAR(255)
)
BEGIN
    DECLARE v_departamento_count INT;
    
    -- Validar que el parámetro no sea nulo o vacío
    IF p_address_departamento IS NULL OR p_address_departamento = '' THEN
        SIGNAL SQLSTATE '45000' 
        SET MESSAGE_TEXT = 'El parámetro p_address_provincia no puede ser nulo o vacío';
    END IF;
    
    -- Verificar si el p_address_departamento existe
    SELECT COUNT(*) INTO v_departamento_count
    FROM oferta_precios_peso
    WHERE address_departamento = p_address_departamento;
    
    IF v_departamento_count = 0 THEN
        SIGNAL SQLSTATE '45000' 
        SET MESSAGE_TEXT = 'El provincia especificado no existe';
    END IF;
    
    -- Obtener las provincias
    SELECT 
        DISTINCT(address_distrito) AS address_distrito
    FROM oferta_precios_peso
    WHERE address_departamento = p_address_departamento
    ORDER BY address_distrito;
END $$
DELIMITER ;
-- Ejemplo de llamada válida
CALL USP_WEB_OPE_ENVIO_DISTRITO('Lima Metropolitana');

-- Ejemplo de llamada que generará error
-- CALL USP_WEB_OPE_ENVIO_PROVINCIAS('');