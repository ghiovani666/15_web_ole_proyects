DROP PROCEDURE IF EXISTS USP_OPE_PEDIDOS_LISTAR_FILTRAR;

DELIMITER $$
CREATE PROCEDURE USP_OPE_PEDIDOS_LISTAR_FILTRAR(
    IN estado_ INT,
    IN fecha_desde DATE,
    IN fecha_hasta DATE
)
BEGIN
    -- Declarar variable para lista de estados
    DECLARE estado_lista VARCHAR(50);
    
    -- Validar fechas (si no se proporcionan, usar rangos extremos)
    IF fecha_desde IS NULL THEN
        SET fecha_desde = '1900-01-01';
    END IF;
    
    IF fecha_hasta IS NULL THEN
        SET fecha_hasta = '2999-12-31';
    END IF;
    
    -- Determinar lista de estados según el parámetro
    IF estado_ IN (1, 2, 3) THEN
        SET estado_lista = '1,2,3';
    ELSEIF estado_ IN (6, 7) THEN
        SET estado_lista = '6,7';
    ELSE
        SET estado_lista = CAST(estado_ AS CHAR);
    END IF;
    
    -- Consulta principal con mejoras
    SET @sql = CONCAT('
        SELECT
            ROW_NUMBER() OVER (ORDER BY AE.id_pedido DESC) AS RowIndex,
            AE.id_pedido,
            DATE_FORMAT(AE.created_at, ''%Y-%m-%d %H:%i:%s'') AS created_at,
            AE.codigo_pedido,
            CASE 
                WHEN AC.nombre IS NULL THEN US.`name` 
                ELSE CONCAT(AC.nombre, '' '', AC.apellido) 
            END AS cliente_nombre,
            AE.direccion_envio_ubicacion,
            SUM(OPP.pro_cantidad) AS pro_cantidad,
            SUM(OPP.pro_precio * OPP.pro_cantidad) AS pro_total,
            CASE 
                WHEN AE.estado IN (1, 2, 3) THEN ''Pendiente''
                WHEN AE.estado = 4 THEN ''Delivery''
                WHEN AE.estado = 5 THEN ''Entregado''
                WHEN AE.estado IN (6, 7) THEN ''Cancelado''
                ELSE ''Desconocido''
            END AS estado_descripcion
        FROM ope_pedidos AE 
        INNER JOIN ope_pedidos_producto OPP ON AE.id_pedido = OPP.id_pedido
        LEFT JOIN administracion_cliente AC ON AE.id_cliente = AC.id_cliente
        LEFT JOIN users US ON AC.id_usuario = US.id
        WHERE AE.estado IN (', estado_lista, ')
          AND DATE(AE.created_at) BETWEEN ''', fecha_desde, ''' AND ''', fecha_hasta, '''
          -- AND AE.deleted_at IS NULL
        GROUP BY AE.id_pedido, AE.created_at, AE.codigo_pedido, cliente_nombre, 
                 AE.direccion_envio_ubicacion, AE.estado
        ORDER BY AE.id_pedido DESC');
    
    PREPARE stmt FROM @sql;
    EXECUTE stmt;
    DEALLOCATE PREPARE stmt;
    
    -- Obtener contadores por estado (información adicional completa)
    SELECT 
        COUNT(CASE WHEN estado IN (1, 2, 3) THEN 1 END) AS total_pendientes,
        COUNT(CASE WHEN estado = 4 THEN 1 END) AS total_deliverys,
        COUNT(CASE WHEN estado = 5 THEN 1 END) AS total_entregados,
        COUNT(CASE WHEN estado IN (6, 7) THEN 1 END) AS total_cancelados,
        COUNT(CASE WHEN estado NOT IN (1, 2, 3, 4, 5, 6, 7) THEN 1 END) AS total_desconocidos,
        COUNT(*) AS total_general,
        
        -- Contadores específicos para cada estado individual
        COUNT(CASE WHEN estado = 1 THEN 1 END) AS total_estado_1,
        COUNT(CASE WHEN estado = 2 THEN 1 END) AS total_estado_2,
        COUNT(CASE WHEN estado = 3 THEN 1 END) AS total_estado_3,
        COUNT(CASE WHEN estado = 4 THEN 1 END) AS total_estado_4,
        COUNT(CASE WHEN estado = 5 THEN 1 END) AS total_estado_5,
        COUNT(CASE WHEN estado = 6 THEN 1 END) AS total_estado_6,
        COUNT(CASE WHEN estado = 7 THEN 1 END) AS total_estado_7,
        
        -- Porcentajes
        ROUND(COUNT(CASE WHEN estado IN (1, 2, 3) THEN 1 END) * 100.0 / COUNT(*), 2) AS porcentaje_pendientes,
        ROUND(COUNT(CASE WHEN estado = 4 THEN 1 END) * 100.0 / COUNT(*), 2) AS porcentaje_deliverys,
        ROUND(COUNT(CASE WHEN estado = 5 THEN 1 END) * 100.0 / COUNT(*), 2) AS porcentaje_entregados,
        ROUND(COUNT(CASE WHEN estado IN (6, 7) THEN 1 END) * 100.0 / COUNT(*), 2) AS porcentaje_cancelados
    FROM ope_pedidos
    WHERE 
        -- deleted_at IS NULL AND 
        DATE(created_at) BETWEEN fecha_desde AND fecha_hasta;
END $$
DELIMITER ;

-- Ejemplos de llamada
CALL USP_OPE_PEDIDOS_LISTAR_FILTRAR(1, null, null);  -- Pendientes (1,2,3)
#CALL USP_OPE_PEDIDOS_LISTAR_FILTRAR(4, '2023-01-01', '2023-12-31');  -- Deliverys en rango de fechas
#CALL USP_OPE_PEDIDOS_LISTAR_FILTRAR(6, null, null);  -- Cancelados (6,7)