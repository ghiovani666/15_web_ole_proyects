DROP  PROCEDURE IF EXISTS USP_WEB_OPE_PEDIDOS_CREAR;

DELIMITER$$
CREATE PROCEDURE USP_WEB_OPE_PEDIDOS_CREAR(

IN txt_nombre 						VARCHAR(255),
IN txt_apellido 					VARCHAR(255),
IN txt_email 							VARCHAR(255),
IN txt_direccion 					VARCHAR(255),
IN txt_dni 								VARCHAR(255),
IN txt_ruc 								VARCHAR(255),

IN cb_pais 								VARCHAR(255),
IN cb_ciudad 							VARCHAR(255),
IN cb_distrito 						VARCHAR(255),
IN codigo_pedido_					VARCHAR(255),
IN codigo_boleta_o_factura_	VARCHAR(255),
IN id_cliente_					  VARCHAR(255),
								
IN check_terminos_					  TINYINT,
IN check_direccion_envio_		  TINYINT,
IN check_privacidad_cliente_  TINYINT,
IN radio_metodo_pago_				  TINYINT

)
BEGIN
	
		INSERT INTO `ope_pedidos` (
		
		  #`codigo_pedido`
		#, `id_cliente`
		#, `metodo_pago`
		#, `metodo_envio`
		  `direccion_envio_nombre`
		, `direccion_envio_apellido`
		, `direccion_envio_correo`
		, `direccion_envio_ubicacion`
		, `direccion_envio_dni`
		, `direccion_envio_ruc`
		
		, `direccion_envio_pais`
		, `direccion_envio_ciudad`
		, `direccion_envio_distrito`
		
		#, `estado`
		, `created_at`
		, `updated_at`
		, `Activo`
		, codigo_pedido
		, codigo_boleta_o_factura
		, id_cliente

		, check_terminos
		, check_direccion_envio
		, check_privacidad_cliente
		, radio_metodo_pago

		)
		
		 VALUES (
		   txt_nombre
		 , txt_apellido
		 , txt_email
		 , txt_direccion
		 , txt_dni
		 , txt_ruc
		 
		 , cb_pais
		 , cb_ciudad
		 , cb_distrito
		 
		 , NOW()
		 , NOW()
		 , 'S'
		 , codigo_pedido_
		 , codigo_boleta_o_factura_
		 , id_cliente_
		 
		 , check_terminos_
		 , check_direccion_envio_
		 , check_privacidad_cliente_
		 , radio_metodo_pago_
		 );
 
    -- Obtenemos el último ID insertado
    SELECT LAST_INSERT_ID() AS id_pedido;
		
END$$

DELIMITER;

 -- CALL USP_WEB_OPE_PEDIDOS_CREAR('JORGE')
