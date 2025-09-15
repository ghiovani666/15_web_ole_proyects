

DROP  PROCEDURE IF EXISTS USP_SEGURIDAD_PERFIL_ASIGNAR;
 
DELIMITER$$
CREATE PROCEDURE USP_SEGURIDAD_PERFIL_ASIGNAR(
IN id_usuario_ 					INT,
IN cadena_id_perfil 		TEXT
)
BEGIN
-- Referencia: getUpdateWUfromVRFILE
 DECLARE count INT Default 0 ;
 DECLARE valor1_ VARCHAR(255);
 
			
 read_loop: LOOP
         SET count	 = count+1;
         SET valor1_ = SPLIT_STR(cadena_id_perfil,"|",count);
				 
         IF valor1_ ='' THEN
            LEAVE read_loop;
         END IF;

				 INSERT INTO `seguridad_perfil_users` (`id_usuario`, `id_perfil`, `created_at`) VALUES (id_usuario_,valor1_,NOW());
			 
 END LOOP read_loop;
 
						
END$$

DELIMITER;


