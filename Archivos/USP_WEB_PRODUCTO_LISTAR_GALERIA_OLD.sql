DROP PROCEDURE IF EXISTS USP_WEB_PRODUCTO_LISTAR_GALERIA1;

DELIMITER $$
CREATE PROCEDURE `USP_WEB_PRODUCTO_LISTAR_GALERIA1`(
    IN page INT, 
    IN page_size INT,
    IN id_usuario_ INT,
    IN id_producto_categoria_ VARCHAR(255),
    IN id_producto_categoria_sub_ VARCHAR(255),
    OUT total_records INT
)
BEGIN
    DECLARE offset_ INT;
    DECLARE where_clause LONGTEXT DEFAULT '';
    
    SET offset_ = (page - 1) * page_size;
    
    -- Construir WHERE común
    IF id_producto_categoria_ != '' AND id_producto_categoria_sub_ != '' THEN
        SET where_clause = CONCAT('
            WHERE AE.id_producto_categoria IN (', id_producto_categoria_, ')
            AND AE.id_producto_categoria_sub IN (', id_producto_categoria_sub_, ')');
    END IF;
    
    -- Obtener el total de registros
    SET @sql_count = CONCAT('
        SELECT COUNT(*) INTO @total
        FROM administracion_producto AE
        ', where_clause);
    
    PREPARE stmt_count FROM @sql_count;
    EXECUTE stmt_count;
    DEALLOCATE PREPARE stmt_count;
    
    SET total_records = @total;
    
    -- Consulta principal
    SET @sql = CONCAT('
        WITH listaFavoritos AS (
            SELECT * FROM web_favoritos WHERE id_usuario = ', id_usuario_, '
        )
        SELECT
            ROW_NUMBER() OVER (ORDER BY AE.id_producto DESC) AS RowIndex,
            AE.id_producto,
            AE.nombre AS titulo,
            AE.descripcion,
            AE.precio,
            AE.stock,
            AE.created_at,
            AE.Activo,
            APC.nombre AS nombre_categoria,
            AE.url_imagen,
            WF.id_usuario,
            WF.id_favorito
        FROM administracion_producto AE
        INNER JOIN administracion_producto_categoria APC 
            ON AE.id_producto_categoria = APC.id_producto_categoria
        LEFT JOIN listaFavoritos WF 
            ON AE.id_producto = WF.id_producto
        ', where_clause, '
        ORDER BY AE.id_producto DESC
        LIMIT ', page_size, ' OFFSET ', offset_);
    
    PREPARE stmt FROM @sql;
    EXECUTE stmt;
    DEALLOCATE PREPARE stmt;
END $$
DELIMITER ;


CALL USP_WEB_PRODUCTO_LISTAR_GALERIA(1,79,0,'1','1,2,4');
