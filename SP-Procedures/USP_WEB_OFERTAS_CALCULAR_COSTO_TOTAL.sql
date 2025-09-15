DROP PROCEDURE IF EXISTS USP_WEB_OFERTAS_CALCULAR_COSTO_TOTAL;

DELIMITER$$
-- Procedimiento para calcular costo total
CREATE PROCEDURE USP_WEB_OFERTAS_CALCULAR_COSTO_TOTAL(
    IN p_productos JSON,
    IN p_distrito VARCHAR(100),
    OUT p_subtotal DECIMAL(10,2),
    OUT p_costo_envio DECIMAL(10,2),
    OUT p_total DECIMAL(10,2),
    OUT p_envio_gratis BOOLEAN,
    OUT p_bono_oferta BOOLEAN
)
BEGIN
    DECLARE v_peso_total DECIMAL(10,3) DEFAULT 0;
    DECLARE v_subtotal_calculado DECIMAL(10,2) DEFAULT 0;
    DECLARE v_monto_minimo_envio_gratis DECIMAL(10,2);
    DECLARE v_costo_base DECIMAL(10,2);
    DECLARE v_costo_por_kg DECIMAL(10,2);
    
    -- Calcular peso total y subtotal
    SELECT 
        SUM(producto->>'$.peso'),
        SUM((SELECT precio FROM oferta_precios_peso 
             WHERE activo = 1 AND 
                   producto->>'$.peso' BETWEEN rango_min AND rango_max) * producto->>'$.peso')
    INTO v_peso_total, v_subtotal_calculado
    FROM JSON_TABLE(p_productos, '$[*]' COLUMNS(
        peso DECIMAL(10,3) PATH '$.peso'
    )) AS producto;
    
    -- Obtener costos de envío
    SELECT costo_base, costo_por_kg, monto_minimo_envio_gratis
    INTO v_costo_base, v_costo_por_kg, v_monto_minimo_envio_gratis
    FROM oferta_costo_envios
    WHERE distrito = p_distrito AND activo = 1
    LIMIT 1;
    
    -- Calcular costo de envío
    IF v_subtotal_calculado >= v_monto_minimo_envio_gratis THEN
        SET p_costo_envio = 0;
        SET p_envio_gratis = TRUE;
        SET p_bono_oferta = TRUE;
    ELSE
        SET p_costo_envio = v_costo_base + (v_peso_total * v_costo_por_kg);
        SET p_envio_gratis = FALSE;
        SET p_bono_oferta = FALSE;
    END IF;
    
    SET p_subtotal = v_subtotal_calculado;
    SET p_total = p_subtotal + p_costo_envio;
END$$