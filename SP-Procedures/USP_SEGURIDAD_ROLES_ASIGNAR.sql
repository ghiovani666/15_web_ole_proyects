

DROP  PROCEDURE IF EXISTS USP_SEGURIDAD_ROLES_ASIGNAR;
 
DELIMITER$$
CREATE PROCEDURE USP_SEGURIDAD_ROLES_ASIGNAR(
IN id_perfil_ 					INT,
IN cadena_id_roles 		TEXT
)
BEGIN
-- Referencia: getUpdateWUfromVRFILE
 DECLARE count INT Default 0 ;
 DECLARE valor1_ VARCHAR(255);
 
			
 read_loop: LOOP
         SET count	 = count+1;
         SET valor1_ = SPLIT_STR(cadena_id_roles,"|",count);
				 
         IF valor1_ ='' THEN
            LEAVE read_loop;
         END IF;

				 INSERT INTO `seguridad_roles_perfil` (`id_perfil`, `id_roles`, `created_at`) VALUES (id_perfil_,valor1_,NOW());
			 
 END LOOP read_loop;
 
						
END$$

DELIMITER;


