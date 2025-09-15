DROP PROCEDURE IF EXISTS USP_WEB_OPE_PEDIDO_LISTAR;

DELIMITER$$
CREATE PROCEDURE `USP_WEB_OPE_PEDIDO_LISTAR`(
IN page 			INT, 
IN page_size 	INT,
IN id_usuario_ INT
)
BEGIN

		DECLARE id_cliente_ INT;
		DECLARE cantidad_ 	INT;
		DECLARE offset_ 		INT;
		
	  SET offset_ = (page - 1) * page_size;
		
		SELECT 
			AC.id_cliente INTO id_cliente_ 
		FROM users U INNER JOIN administracion_cliente AC  ON  U.id=AC.id_usuario
		WHERE AC.id_usuario=id_usuario_;
		
		SELECT 
			COUNT(DISTINCT(OPP.id_pedido)) INTO cantidad_
		FROM  ope_pedidos OP INNER JOIN ope_pedidos_producto OPP ON OP.id_pedido=OPP.id_pedido
		WHERE OP.id_cliente=id_cliente_;
			
		#OBTENEMOS EL TOTAL DE LA PAGINA EN GRUPOS PARA EL PAGINADO

		/*
		WITH obtener_cliente AS (
		SELECT AC.id_cliente FROM users U INNER JOIN administracion_cliente AC  ON  U.id=AC.id_usuario
		WHERE AC.id_usuario=1
		)	 
		*/		 
						SELECT
									 ROW_NUMBER() OVER (ORDER BY OPP.id_pedido_producto) AS RowIndex
									,OPP.id_pedido_producto
									,OPP.pro_nombre
									,OPP.pro_cantidad
									,OPP.pro_precio
									,OPP.pro_url_imagen
									
									,OPP.id_pedido
								  ,OPP.codigo_producto
									,OP.codigo_pedido
									,OPP.id_producto
									,cantidad_ as cantidad
									,OP.created_at
									,OP.subido_comprobante_url
									,OP.comprobante_conforme
									
						FROM  ope_pedidos OP INNER JOIN ope_pedidos_producto OPP ON OP.id_pedido=OPP.id_pedido
						WHERE OP.id_cliente=id_cliente_
						ORDER BY OPP.id_pedido_producto DESC LIMIT page_size OFFSET offset_;
					
					 
	END$$

CALL USP_WEB_OPE_PEDIDO_LISTAR(1,999,1);

