DROP  PROCEDURE IF EXISTS USP_WEB_OPE_PEDIDOS_PRODUCTO_CREAR;

DELIMITER$$
CREATE PROCEDURE USP_WEB_OPE_PEDIDOS_PRODUCTO_CREAR(

IN id_pedido_ 						VARCHAR(255),
IN codigo_producto_ 			VARCHAR(255),
IN cantidad_ 							VARCHAR(255),
IN id_producto_ 					INT,
IN url_imagen_ 						VARCHAR(255),

IN name_ 						   		VARCHAR(255),
IN price_ 						 		VARCHAR(255),
IN descripcion_ 				  TEXT

)
BEGIN
	
	DECLARE is_url_imagen VARCHAR(255);
	
	SET is_url_imagen = REPLACE(url_imagen_, 'storage_', 'storage_cliente');
	
				
	 # 1. =====================INSERTANDO DETALLE DEL PRODUCTO
 INSERT INTO `ope_pedidos_producto`(
		
				 `id_pedido`
				 
			 , `codigo_producto`
			 , `id_producto`
			 , `pro_nombre`
			 , `pro_descripcion`
			 , `pro_precio`
			 
			 , `pro_cantidad`
			 , `pro_url_imagen`
		 
				, `created_at`
				, `updated_at`
				, `Activo`
				)
 VALUES( 
				 id_pedido_
			 , codigo_producto_
			 , id_producto_
			 
			 , name_
			 , descripcion_
			 , price_
			 
			 ,  cantidad_ 
			 ,  is_url_imagen
			 ,  NOW()
			 ,  NOW()
			 ,  'S');

 
 # 2. =====================INSERTANDO LA FICHA TECNICA
 INSERT INTO `ope_pedidos_ficha_tecnica` (
		
				   id_pedido
				, `id_producto`
				, `orden`
				, `titulo`
				, `descripcion` 
		 
				, `created_at`
				, `updated_at`

				)
 SELECT 
		   id_pedido_
		, `id_producto`
		, `orden`
		, `titulo`
		, `descripcion` 
				
		 , NOW()
		 , NOW()

		 
 FROM administracion_producto_ficha_tecnica WHERE id_producto = id_producto_;
 
 

END$$

DELIMITER;

 
