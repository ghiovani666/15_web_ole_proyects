DROP PROCEDURE IF EXISTS USP_WEB_OPE_ENVIO_CALCULAR;

DELIMITER $$
CREATE PROCEDURE `USP_WEB_OPE_ENVIO_CALCULAR`(
   IN p_address_departamento VARCHAR(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
	  IN p_address_distrito VARCHAR(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
	 
   IN p_rango_min_max DECIMAL(10,3),
   IN p_paqueta_medidas VARCHAR(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
   IN p_paquete_dimencion VARCHAR(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci
)
BEGIN
    -- Declaración de variables para el resultado con la misma collation
    DECLARE v_precio DECIMAL(10,2);
    DECLARE v_distrito VARCHAR(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
    DECLARE v_rango_min DECIMAL(10,3);
    DECLARE v_rango_max DECIMAL(10,3);
    DECLARE v_paqueta_medidas VARCHAR(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
    
		 DECLARE v_pago_contra_entrega VARCHAR(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
		 DECLARE v_hora_regresiva VARCHAR(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
		 DECLARE v_hora_regresiva_descripcion VARCHAR(900) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
    -- Consulta principal con filtros dinámicos y conversión explícita de collation
    SELECT
		 pp.pago_contra_entrega,
		 pp.hora_regresiva,
		 pp.hora_regresiva_descripcion,
		
        pp.address_distrito,
        pp.rango_min,
        pp.rango_max,
        pp.precio,
        pp.paqueta_medidas
    INTO
		v_pago_contra_entrega,
		v_hora_regresiva,
		v_hora_regresiva_descripcion,
		
        v_distrito,
        v_rango_min,
        v_rango_max,
        v_precio,
        v_paqueta_medidas
    FROM 
        oferta_precios_peso pp 
WHERE 
         pp.address_departamento COLLATE utf8mb4_unicode_ci = p_address_departamento 
				 AND pp.address_distrito COLLATE utf8mb4_unicode_ci = p_address_distrito
				 
        -- Filtro por rango (si se proporciona)
        AND (p_rango_min_max IS NULL OR (p_rango_min_max >= pp.rango_min AND p_rango_min_max <= pp.rango_max))

        -- Filtro por paquete medidas (si se proporciona)
        AND (p_paqueta_medidas IS NULL OR pp.paqueta_medidas COLLATE utf8mb4_unicode_ci = p_paqueta_medidas)
        -- Filtro por dimensión de paquete (si se proporciona)
        AND (p_paquete_dimencion IS NULL OR pp.paquete_dimencion COLLATE utf8mb4_unicode_ci = p_paquete_dimencion)
    ORDER BY
        -- Prioriza registros con rango más específico cuando se busca por peso
        CASE WHEN p_rango_min_max IS NOT NULL THEN pp.rango_max - pp.rango_min ELSE 0 END
    LIMIT 1;
    
    -- Devolver los resultados
    SELECT 
		(SELECT contacto_direccion FROM web_footer WHERE id_footer=1) as contacto_direccion,
		(CASE WHEN v_pago_contra_entrega='1' THEN 'Page al momento de la entrega' ELSE null END) AS pago_contra_entrega,
		v_hora_regresiva AS hora_regresiva,
		v_hora_regresiva_descripcion AS hora_regresiva_descripcion,
		
        v_distrito AS distrito,
				p_address_departamento AS address_departamento,
        v_rango_min AS rango_minimo,
        v_rango_max AS rango_maximo,
        v_precio AS precio_envio,
        v_paqueta_medidas AS tipo_paquete,
        CASE 
            WHEN p_rango_min_max IS NOT NULL AND p_rango_min_max BETWEEN v_rango_min AND v_rango_max 
            THEN 'OK' 
            ELSE 'FUERA_DE_RANGO' 
        END AS estado_rango;
END$$

DELIMITER ;
-- 
-- Ejemplo de llamada
CALL USP_WEB_OPE_ENVIO_CALCULAR('Lima Metropolitana','Breña','0.50','PAQUETE S','1');