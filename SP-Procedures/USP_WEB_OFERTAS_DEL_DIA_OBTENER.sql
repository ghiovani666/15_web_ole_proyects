DROP PROCEDURE IF EXISTS USP_WEB_OFERTAS_DEL_DIA_OBTENER;

DELIMITER $$
CREATE PROCEDURE `USP_WEB_OFERTAS_DEL_DIA_OBTENER`(
    IN p_id_oferta_dia INT
)
BEGIN
    -- Validar parámetro de entrada
    IF p_id_oferta_dia IS NULL OR p_id_oferta_dia <= 0 THEN
        SIGNAL SQLSTATE '45000' 
        SET MESSAGE_TEXT = 'El ID de oferta del día debe ser un valor positivo';
    END IF;
    
    -- Consulta optimizada con JOIN en lugar de subconsultas
    SELECT
        ROW_NUMBER() OVER (ORDER BY AE.id_oferta_dia) AS RowIndex,
        AE.id_oferta_dia,
        AE.id_producto,
        AE.nombre_oferta,
        AE.precio_oferta,
        AE.precio_original,
        AE.start_time,
        AE.end_time,
        AE.cantidad_disponible,
        AE.cantidad_vendida,
        AE.Activo,
        AE.id_membresia,
        AE.segundo_id_producto,
        AE.segundo_nombre_oferta,
        AE.segundo_precio_oferta,
        AP.precio AS segundo_precio_original,
        AP.stock AS segundo_cantidad_disponible
    FROM oferta_del_dia AE
    LEFT JOIN administracion_producto AP ON AE.segundo_id_producto = AP.id_producto
    WHERE AE.id_oferta_dia = p_id_oferta_dia;
END$$

DELIMITER ;