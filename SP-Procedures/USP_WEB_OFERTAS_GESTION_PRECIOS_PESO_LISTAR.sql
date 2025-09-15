DROP PROCEDURE IF EXISTS USP_WEB_OFERTAS_GESTION_PRECIOS_PESO_LISTAR;

DELIMITER $$
-- Procedimiento para administrar precios por peso
CREATE PROCEDURE USP_WEB_OFERTAS_GESTION_PRECIOS_PESO_LISTAR()
BEGIN

        SELECT 
            opp.*,
            COALESCE(ap.id_producto, 'Sin productos') as id_producto,
            COALESCE(ap.nombre, 'Ninguno') as nombre_producto,
            COALESCE(ap.peso_kilogramo, 0) as peso_actual
        FROM 
            oferta_precios_peso opp
        LEFT JOIN 
            administracion_producto ap 
            ON ap.peso_kilogramo COLLATE utf8mb4_general_ci >= opp.rango_min COLLATE utf8mb4_general_ci
            AND ap.peso_kilogramo COLLATE utf8mb4_general_ci <= opp.rango_max COLLATE utf8mb4_general_ci
        ORDER BY 
            opp.rango_min COLLATE utf8mb4_general_ci, 
            ap.peso_kilogramo COLLATE utf8mb4_general_ci;

END$$
DELIMITER ;

CALL USP_WEB_OFERTAS_GESTION_PRECIOS_PESO_LISTAR();