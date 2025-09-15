 DROP PROCEDURE IF EXISTS USP_WEB_OFERTAS_DEL_DIA;

DELIMITER$$
CREATE PROCEDURE USP_WEB_OFERTAS_DEL_DIA(
    IN p_action VARCHAR(10),
    IN p_id_oferta_dia INT,
    IN p_id_producto INT,
    IN p_nombre_oferta VARCHAR(255),
    IN p_precio_oferta VARCHAR(255),
		
    IN p_precio_original VARCHAR(255),
    IN p_start_time DATETIME,
    IN p_end_time DATETIME,
    IN p_cantidad_disponible INT,
    IN p_Activo CHAR(1),
		
		IN p_id_membresia INT,
		IN p_segundo_id_producto INT,
		IN p_segundo_nombre_oferta VARCHAR(255),
		IN p_segundo_precio_oferta VARCHAR(255)
)
BEGIN
    IF p_action = 'INSERT' THEN
        -- Aseguramos que solo haya una oferta activa
        -- DELETE FROM oferta_del_dia WHERE Activo = 'S';
				UPDATE oferta_del_dia set Activo='N';
        
        INSERT INTO oferta_del_dia (
            id_producto, 
            nombre_oferta, 
            precio_oferta, 
            precio_original, 
            start_time, 
            end_time, 
            cantidad_disponible, 
            cantidad_vendida,
            Activo,
						id_membresia,
            created_at,
            updated_at,
						
						segundo_id_producto,
						segundo_nombre_oferta,
						segundo_precio_oferta
						
        ) VALUES (
            p_id_producto,
            p_nombre_oferta,
            p_precio_oferta,
            p_precio_original,
            p_start_time,
            p_end_time,
            p_cantidad_disponible,
            0, -- cantidad_vendida inicia en 0
            p_Activo,
						p_id_membresia,
            NOW(),
            NOW(),
						
						p_segundo_id_producto,
						p_segundo_nombre_oferta,
						p_segundo_precio_oferta
						
        );
    ELSEIF p_action = 'UPDATE' THEN
        UPDATE oferta_del_dia 
        SET 
            id_producto = p_id_producto,
            nombre_oferta = p_nombre_oferta,
            precio_oferta = p_precio_oferta,
            precio_original = p_precio_original,
            start_time = p_start_time,
            end_time = p_end_time,
            cantidad_disponible = p_cantidad_disponible,
            Activo = p_Activo,
						id_membresia=p_id_membresia,
            updated_at = NOW(),
						
						segundo_id_producto = p_segundo_id_producto,
						segundo_nombre_oferta = p_segundo_nombre_oferta,
						segundo_precio_oferta = p_segundo_precio_oferta
						
        WHERE id_oferta_dia = p_id_oferta_dia;
    ELSEIF p_action = 'DELETE' THEN
        DELETE FROM oferta_del_dia WHERE id_oferta_dia = p_id_oferta_dia;
    ELSEIF p_action = 'DEACTIVATE' THEN
        UPDATE oferta_del_dia SET Activo = 'N' WHERE id_oferta_dia = p_id_oferta_dia;
    END IF;
END$$