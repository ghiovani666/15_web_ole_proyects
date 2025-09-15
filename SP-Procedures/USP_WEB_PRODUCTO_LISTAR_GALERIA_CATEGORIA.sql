
DROP PROCEDURE IF EXISTS USP_WEB_PRODUCTO_LISTAR_GALERIA_CATEGORIA;

DELIMITER $$
CREATE PROCEDURE `USP_WEB_PRODUCTO_LISTAR_GALERIA_CATEGORIA`(IN p_busqueda VARCHAR(255))
BEGIN
    -- Primero obtenemos TODAS las categorías que NO tienen subcategorías
    CREATE TEMPORARY TABLE IF NOT EXISTS temp_categorias_sin_sub AS
    SELECT 
        CA.id_producto_categoria,
        TRIM(CA.nombre) AS nombre_categoria,
        NULL AS id_producto_categoria_sub,
        NULL AS nombre_categoria_sub,
        COUNT(P.id_producto) AS total_productos
    FROM administracion_producto_categoria CA
    LEFT JOIN administracion_producto_categoria_sub SUB ON CA.id_producto_categoria = SUB.id_producto_categoria
    LEFT JOIN administracion_producto P ON CA.id_producto_categoria = P.id_producto_categoria 
                                     AND P.id_producto_categoria_sub IS NULL
    WHERE SUB.id_producto_categoria_sub IS NULL  -- Solo categorías sin subcategorías
        AND (p_busqueda IS NULL OR p_busqueda = '' OR
             P.nombre LIKE CONCAT('%', p_busqueda, '%') OR 
             P.descripcion LIKE CONCAT('%', p_busqueda, '%') OR
             CA.nombre LIKE CONCAT('%', p_busqueda, '%'))
    GROUP BY CA.id_producto_categoria, CA.nombre;
    
    -- Luego obtenemos las categorías que SÍ tienen subcategorías (relación normal)
    CREATE TEMPORARY TABLE IF NOT EXISTS temp_categorias_con_sub AS
    SELECT 
        CA.id_producto_categoria,
        TRIM(CA.nombre) AS nombre_categoria,
        TRIM(CAST(SUB.id_producto_categoria_sub AS CHAR)) AS id_producto_categoria_sub,
        TRIM(SUB.nombre) AS nombre_categoria_sub,
        COUNT(DISTINCT P.id_producto) AS total_productos
    FROM administracion_producto_categoria CA
    JOIN administracion_producto_categoria_sub SUB ON CA.id_producto_categoria = SUB.id_producto_categoria
    LEFT JOIN administracion_producto P ON SUB.id_producto_categoria_sub = P.id_producto_categoria_sub 
                                      AND CA.id_producto_categoria = P.id_producto_categoria
    WHERE (p_busqueda IS NULL OR p_busqueda = '' OR
           P.nombre LIKE CONCAT('%', p_busqueda, '%') OR 
           P.descripcion LIKE CONCAT('%', p_busqueda, '%') OR
           CA.nombre LIKE CONCAT('%', p_busqueda, '%') OR
           SUB.nombre LIKE CONCAT('%', p_busqueda, '%'))
    GROUP BY CA.id_producto_categoria, CA.nombre, SUB.id_producto_categoria_sub, SUB.nombre;
    
    -- Unimos ambos resultados - MOSTRAMOS TODAS las categorías sin subcategorías
    SELECT 
        ROW_NUMBER() OVER (
            ORDER BY 
                CASE 
                    WHEN id_producto_categoria_sub IS NULL THEN 1 
                    ELSE 0 
                END,
                id_producto_categoria,
                id_producto_categoria_sub
        ) AS RowIndex,
        id_producto_categoria,
        nombre_categoria,
        COALESCE(id_producto_categoria_sub, '') AS id_producto_categoria_sub,
        COALESCE(nombre_categoria_sub, '') AS nombre_categoria_sub,
        total_productos
    FROM (
        SELECT * FROM temp_categorias_sin_sub
        UNION ALL
        SELECT * FROM temp_categorias_con_sub
        WHERE total_productos > 0  -- Para categorías con subcategorías, solo mostramos si tienen productos
    ) AS combined_data
    ORDER BY 
        CASE 
            WHEN id_producto_categoria_sub IS NULL THEN 1 
            ELSE 0 
        END,
        id_producto_categoria,
        id_producto_categoria_sub;
    
    -- Limpiamos las tablas temporales
    DROP TEMPORARY TABLE IF EXISTS temp_categorias_sin_sub;
    DROP TEMPORARY TABLE IF EXISTS temp_categorias_con_sub;
END $$
DELIMITER ;

CALL USP_WEB_PRODUCTO_LISTAR_GALERIA_CATEGORIA(null);

/*
DROP PROCEDURE IF EXISTS USP_WEB_PRODUCTO_LISTAR_GALERIA_CATEGORIA;

DELIMITER $$
CREATE PROCEDURE `USP_WEB_PRODUCTO_LISTAR_GALERIA_CATEGORIA`(IN p_busqueda VARCHAR(255))
BEGIN
    -- Primero obtenemos las categorías principales con sus productos (sin subcategoría)
    CREATE TEMPORARY TABLE IF NOT EXISTS temp_categorias AS
    SELECT 
        CA.id_producto_categoria,
        TRIM(CA.nombre) AS nombre_categoria,
        NULL AS id_producto_categoria_sub,
        NULL AS nombre_categoria_sub,
        COUNT(P.id_producto) AS total_productos
    FROM administracion_producto_categoria CA
    LEFT JOIN administracion_producto P ON CA.id_producto_categoria = P.id_producto_categoria 
                                     AND P.id_producto_categoria_sub IS NULL
                                     -- AND P.estado = 1  -- Solo productos activos
    WHERE 
        (p_busqueda IS NULL OR p_busqueda = '' OR
         P.nombre LIKE CONCAT('%', p_busqueda, '%') OR 
         P.descripcion LIKE CONCAT('%', p_busqueda, '%')
         -- OR P.codigo LIKE CONCAT('%', p_busqueda, '%')
				 )
    GROUP BY CA.id_producto_categoria, CA.nombre;
    
    -- Luego obtenemos las subcategorías con sus productos
    CREATE TEMPORARY TABLE IF NOT EXISTS temp_subcategorias AS
    SELECT 
        CA.id_producto_categoria,
        TRIM(CA.nombre) AS nombre_categoria,
        TRIM(CAST(SUB.id_producto_categoria_sub AS CHAR)) AS id_producto_categoria_sub,
        TRIM(SUB.nombre) AS nombre_categoria_sub,
        COUNT(DISTINCT P.id_producto) AS total_productos
    FROM administracion_producto_categoria CA
    JOIN administracion_producto_categoria_sub SUB ON CA.id_producto_categoria = SUB.id_producto_categoria
    LEFT JOIN administracion_producto P ON SUB.id_producto_categoria_sub = P.id_producto_categoria_sub 
                                      AND CA.id_producto_categoria = P.id_producto_categoria
                                      -- AND P.estado = 1  -- Solo productos activos
    WHERE 
        (p_busqueda IS NULL OR p_busqueda = '' OR
         P.nombre LIKE CONCAT('%', p_busqueda, '%') OR 
         P.descripcion LIKE CONCAT('%', p_busqueda, '%') 
				 -- OR P.codigo LIKE CONCAT('%', p_busqueda, '%')
				 )
    GROUP BY CA.id_producto_categoria, CA.nombre, SUB.id_producto_categoria_sub, SUB.nombre;
    
    -- Unimos ambos resultados
    SELECT 
        ROW_NUMBER() OVER (
            ORDER BY 
                CASE 
                    WHEN id_producto_categoria_sub IS NULL THEN 1 
                    ELSE 0 
                END,
                id_producto_categoria,
                id_producto_categoria_sub
        ) AS RowIndex,
        id_producto_categoria,
        nombre_categoria,
        COALESCE(id_producto_categoria_sub, '') AS id_producto_categoria_sub,
        COALESCE(nombre_categoria_sub, '') AS nombre_categoria_sub,
        total_productos
    FROM (
        SELECT * FROM temp_categorias
        UNION ALL
        SELECT * FROM temp_subcategorias
    ) AS combined_data
    WHERE total_productos > 0  -- Solo mostramos categorías con productos
    ORDER BY 
        CASE 
            WHEN id_producto_categoria_sub IS NULL THEN 1 
            ELSE 0 
        END,
        id_producto_categoria,
        id_producto_categoria_sub;
    
    -- Limpiamos las tablas temporales
    DROP TEMPORARY TABLE IF EXISTS temp_categorias;
    DROP TEMPORARY TABLE IF EXISTS temp_subcategorias;
END $$
DELIMITER ;

CALL USP_WEB_PRODUCTO_LISTAR_GALERIA_CATEGORIA(null);
*/