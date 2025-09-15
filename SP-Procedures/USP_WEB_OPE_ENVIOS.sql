 DROP PROCEDURE IF EXISTS SP_ENVIOS_CALCULATE_SHIPPING_COST;

DELIMITER$$
CREATE PROCEDURE `SP_ENVIOS_CALCULATE_SHIPPING_COST`(
    IN p_department_id INT,
    IN p_district_id INT,
    IN p_shipping_agency_id INT,
    IN p_order_amount DECIMAL(10,2),
    OUT p_final_cost DECIMAL(10,2),
    OUT p_is_free BOOLEAN,
    OUT p_estimated_days INT
)
BEGIN
    DECLARE v_shipping_cost DECIMAL(10,2);
    DECLARE v_free_threshold DECIMAL(10,2);
    
    -- Obtener el umbral para envío gratis
    SELECT free_shipping_threshold INTO v_free_threshold FROM envio_shipping_settings LIMIT 1;
    
    -- Verificar si el pedido califica para envío gratis
    IF p_order_amount >= v_free_threshold THEN
        SET p_final_cost = 0;
        SET p_is_free = TRUE;
        SET p_estimated_days = 3;
    ELSE
        -- Buscar costo de envío específico
        SELECT cost, estimated_days INTO v_shipping_cost, p_estimated_days
        FROM envio_shipping_costs
        WHERE department_id = p_department_id
          AND (district_id = p_district_id OR district_id IS NULL)
          AND shipping_agency_id = p_shipping_agency_id
        ORDER BY district_id DESC
        LIMIT 1;
        
        IF v_shipping_cost IS NULL THEN
            SET v_shipping_cost = 15.00;
            SET p_estimated_days = 5;
        END IF;
        
        SET p_final_cost = v_shipping_cost;
        SET p_is_free = FALSE;
    END IF;
END$$

DROP PROCEDURE IF EXISTS SP_ENVIOS_GET_SHIPPING_OPTIONS;

DELIMITER$$
CREATE PROCEDURE `SP_ENVIOS_GET_SHIPPING_OPTIONS`(
    IN p_department_id INT,
    IN p_district_id INT
)
BEGIN
    SELECT 
        sa.id AS agency_id,
        sa.name AS agency_name,
        sc.cost,
        sc.estimated_days,
        CASE 
            WHEN sc.district_id IS NOT NULL THEN 'district'
            ELSE 'department'
        END AS coverage_level
    FROM envio_shipping_agencies sa
    JOIN envio_shipping_costs sc ON sc.shipping_agency_id = sa.id
    WHERE sc.department_id = p_department_id
      AND (sc.district_id = p_district_id OR sc.district_id IS NULL)
    ORDER BY sa.name, coverage_level DESC;
END$$

DROP PROCEDURE IF EXISTS SP_ENVIOS_UPDATE_SHIPPING_COST;

DELIMITER$$
CREATE PROCEDURE `SP_ENVIOS_UPDATE_SHIPPING_COST`(
    IN p_department_id INT,
    IN p_district_id INT,
    IN p_shipping_agency_id INT,
    IN p_new_cost DECIMAL(8,2),
    IN p_new_estimated_days INT
)
BEGIN
    DECLARE v_exists INT;
    
    -- Verificar si ya existe un registro
    SELECT COUNT(*) INTO v_exists
    FROM envio_shipping_costs
    WHERE department_id = p_department_id
      AND (district_id = p_district_id OR (district_id IS NULL AND p_district_id IS NULL))
      AND shipping_agency_id = p_shipping_agency_id;
    
    IF v_exists > 0 THEN
        UPDATE envio_shipping_costs
        SET cost = p_new_cost,
            estimated_days = p_new_estimated_days,
            updated_at = NOW()
        WHERE department_id = p_department_id
          AND (district_id = p_district_id OR (district_id IS NULL AND p_district_id IS NULL))
          AND shipping_agency_id = p_shipping_agency_id;
    ELSE
        INSERT INTO envio_shipping_costs (
            department_id,
            district_id,
            shipping_agency_id,
            cost,
            estimated_days,
            created_at,
            updated_at
        ) VALUES (
            p_department_id,
            p_district_id,
            p_shipping_agency_id,
            p_new_cost,
            p_new_estimated_days,
            NOW(),
            NOW()
        );
    END IF;
END$$