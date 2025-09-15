DROP PROCEDURE IF EXISTS USP_WEB_PRODUCTO_LISTAR_GALERIA;

DELIMITER $$
CREATE PROCEDURE USP_WEB_PRODUCTO_LISTAR_GALERIA(
    IN page INT, 
    IN page_size INT,
    IN id_usuario_ INT,
    IN id_producto_categoria_ VARCHAR(255),
    IN id_producto_categoria_sub_ VARCHAR(255),
    IN solo_categorias_ VARCHAR(255),
    IN orden_ VARCHAR(50),
    IN busqueda_ VARCHAR(255)
)
BEGIN
    DECLARE offset_ INT;
    SET offset_ = (page - 1) * page_size;
    
    -- Construcción de la consulta SQL
    SET @sql = 'SELECT P.id_producto, P.nombre AS titulo, P.descripcion, P.precio, P.precio_old, P.stock, 
                       P.corte_tiempo_promocion, P.precio_yape, P.created_at, P.Activo, 
                       PC.nombre AS nombre_categoria, P.url_imagen, ';
    
    -- Campos adicionales según si hay usuario
    IF id_usuario_ = 0 THEN
        SET @sql = CONCAT(@sql, '0 AS id_usuario, 0 AS id_favorito ');
    ELSE
        SET @sql = CONCAT(@sql, id_usuario_, ' AS id_usuario, 
            IFNULL((SELECT id_favorito FROM web_favoritos 
                   WHERE id_producto = P.id_producto AND id_usuario = ', id_usuario_, '), 0) AS id_favorito ');
    END IF;
    
    -- Continuación de la consulta
    SET @sql = CONCAT(@sql, 'FROM administracion_producto P
        INNER JOIN administracion_producto_categoria PC ON P.id_producto_categoria = PC.id_producto_categoria
        WHERE P.Activo = ''S''');  -- Solo productos activos
    
    -- Filtros condicionales
    IF (id_producto_categoria_ IS NOT NULL AND id_producto_categoria_ != '') THEN
        -- FILTRO PRINCIPAL: Cuando se especifica una categoría
        SET @sql = CONCAT(@sql, ' AND P.id_producto_categoria IN (', id_producto_categoria_, ')');
        
        -- Si también se especifica una subcategoría, filtrar por ambas
        IF (id_producto_categoria_sub_ IS NOT NULL AND id_producto_categoria_sub_ != '') THEN
            SET @sql = CONCAT(@sql, ' AND P.id_producto_categoria_sub IN (', id_producto_categoria_sub_, ')');
        ELSE
            -- Si NO se especifica subcategoría, mostrar productos SIN subcategoría de esa categoría
            SET @sql = CONCAT(@sql, ' AND P.id_producto_categoria_sub IS NULL');
        END IF;
        
    ELSEIF (solo_categorias_ IS NOT NULL AND solo_categorias_ != '') THEN
        -- FILTRO ALTERNATIVO: Solo categorías sin subcategorías (parámetro legacy)
        SET @sql = CONCAT(@sql, ' AND P.id_producto_categoria IN (', solo_categorias_, ') 
                                  AND P.id_producto_categoria_sub IS NULL');
    END IF;
    
    -- Búsqueda por texto
    IF busqueda_ IS NOT NULL AND busqueda_ != '' THEN
        SET @sql = CONCAT(@sql, ' AND (P.nombre LIKE ''%', busqueda_, '%'' 
                          OR P.descripcion LIKE ''%', busqueda_, '%''
                          OR P.codigo_producto LIKE ''%', busqueda_, '%'')');
    END IF;
    
    -- Ordenamiento
    SET @sql = CONCAT(@sql, ' ORDER BY ');
    CASE orden_
        WHEN 'precio_asc' THEN SET @sql = CONCAT(@sql, 'P.precio ASC');
        WHEN 'precio_desc' THEN SET @sql = CONCAT(@sql, 'P.precio DESC');
        WHEN 'mas_vendidos' THEN SET @sql = CONCAT(@sql, 'P.ventas DESC');
        WHEN 'mas_favoritos' THEN SET @sql = CONCAT(@sql, '(SELECT COUNT(*) FROM web_favoritos WF WHERE WF.id_producto = P.id_producto) DESC');
        WHEN 'relevancia' THEN 
            -- Ordenar por relevancia de búsqueda si hay texto de búsqueda
            IF busqueda_ IS NOT NULL AND busqueda_ != '' THEN
                SET @sql = CONCAT(@sql, 
                    'CASE 
                        WHEN P.nombre LIKE ''%', busqueda_, '%'' THEN 1
                        WHEN P.descripcion LIKE ''%', busqueda_, '%'' THEN 2
                        WHEN P.codigo_producto LIKE ''%', busqueda_, '%'' THEN 3
                        ELSE 4
                    END, P.id_producto DESC');
            ELSE
                SET @sql = CONCAT(@sql, 'P.id_producto DESC');
            END IF;
        ELSE SET @sql = CONCAT(@sql, 'P.id_producto DESC');
    END CASE;
    
    -- Paginación
    SET @sql = CONCAT(@sql, ' LIMIT ', page_size, ' OFFSET ', offset_);
    
    -- Ejecutar consulta
    PREPARE stmt FROM @sql;
    EXECUTE stmt;
    DEALLOCATE PREPARE stmt;
END$$
DELIMITER ;



CALL USP_WEB_PRODUCTO_LISTAR_GALERIA(
    1,      -- page
    12,     -- page_size
    0,      -- id_usuario_
    '',  -- id_producto_categoria_ (categories with subcategories)
    '',    -- id_producto_categoria_sub_ (specific subcategory)
    11,     -- solo_categorias_ (no categories without subcategories in this case)
    'relevancia', -- orden_
    '' -- busqueda_
);
