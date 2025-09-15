DROP PROCEDURE IF EXISTS USP_ADMINISTRACION_PRODUCTO_LISTAR_FILTRO;

DELIMITER $$
CREATE PROCEDURE `USP_ADMINISTRACION_PRODUCTO_LISTAR_FILTRO`(
    IN id_producto_tipo_ INT
)
BEGIN
    -- Variables para condiciones dinámicas
    DECLARE where_condition VARCHAR(1000) DEFAULT '';
    DECLARE order_condition VARCHAR(255) DEFAULT 'AE.id_producto DESC';
    DECLARE tipo_producto VARCHAR(50) DEFAULT 'Todos';
    
    -- Configurar condiciones según el tipo
    IF id_producto_tipo_ = 1 THEN
				#SET where_condition = 'WHERE AE.id_producto_tipo = 1 AND AE.Activo = 1';
        SET where_condition = 'WHERE AE.id_producto_tipo = 1';
        SET order_condition = 'AE.id_producto DESC';
        SET tipo_producto = 'Tipo 1';
    ELSEIF id_producto_tipo_ = 2 THEN
        #SET where_condition = 'WHERE AE.id_producto_tipo = 2 AND AE.stock > 0';
				SET where_condition = 'WHERE AE.id_producto_tipo = 2 ';
        SET order_condition = 'AE.id_producto DESC';
        SET tipo_producto = 'Tipo 2';
    ELSEIF id_producto_tipo_ != 0 THEN
        SIGNAL SQLSTATE '45000' 
        SET MESSAGE_TEXT = 'Valor de id_producto_tipo_ no válido. Use 0, 1 o 2.';
    END IF;
    
    -- Consulta única con condiciones dinámicas
    SET @sql = CONCAT('
        SELECT
            ROW_NUMBER() OVER (ORDER BY ', order_condition, ') AS RowIndex,
            AE.id_producto,
            AE.codigo_producto,
            AE.nombre,
            AE.descripcion,
            AE.precio,
            AE.stock,
            AE.url_imagen,
            AE.created_at,
            AE.Activo,
            APC.nombre AS nombre_categoria,
            ''', tipo_producto, ''' AS tipo_producto,
            CONCAT(''$'', FORMAT(AE.precio, 2)) AS precio_formateado
        FROM 
            administracion_producto AE 
            INNER JOIN administracion_producto_categoria APC ON AE.id_producto_categoria = APC.id_producto_categoria
        ', where_condition, '
        ORDER BY ', order_condition
    );
    
    PREPARE stmt FROM @sql;
    EXECUTE stmt;
    DEALLOCATE PREPARE stmt;
END $$
DELIMITER ;

CALL USP_ADMINISTRACION_PRODUCTO_LISTAR_FILTRO(2);

