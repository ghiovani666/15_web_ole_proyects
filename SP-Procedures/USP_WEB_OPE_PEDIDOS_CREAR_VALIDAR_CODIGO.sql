DROP PROCEDURE IF EXISTS USP_WEB_OPE_PEDIDOS_CREAR_VALIDAR_CODIGO;

DELIMITER$$

CREATE PROCEDURE `USP_WEB_OPE_PEDIDOS_CREAR_VALIDAR_CODIGO`(
IN codigo_pedido_ VARCHAR(20)
)
BEGIN

    DECLARE isValue INT;
		DECLARE codigoUltimo VARCHAR(20);
		DECLARE valido VARCHAR(20);

		-- SET time_zone = 'Europe/Madrid';

    SET isValue = (SELECT count(1) FROM ope_pedidos WHERE  codigo_pedido=codigo_pedido_ COLLATE utf8mb4_general_ci); -- COLLATE added); -- '22-0001'

    IF(isValue > 0) THEN
				-- SELECT  CONCAT(SUBSTRING(YEAR(NOW()),3,4),'-' , LPAD((SUBSTRING('22-0885',4,7)+1), 4, 0))
       SET codigoUltimo = (SELECT codigo_pedido FROM ope_pedidos ORDER by id_pedido DESC LIMIT 1);
			 SET valido = CONCAT(SUBSTRING(YEAR(NOW()),3,4),'-' , LPAD((SUBSTRING(codigoUltimo,4,7)+1), 4, 0));
    ELSE
       SET valido = codigo_pedido_ COLLATE utf8mb4_general_ci;-- COLLATE added;
    END IF;

    SELECT valido;

END$$

-- CALL USP_WEB_OPE_PEDIDOS_CREAR_VALIDAR_CODIGO