

DROP  PROCEDURE IF EXISTS USP_SEGURIDAD_PERFIL_ELIMINAR_MULTIPLE;
 
DELIMITER$$
CREATE PROCEDURE USP_SEGURIDAD_PERFIL_ELIMINAR_MULTIPLE(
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

				 DELETE FROM `seguridad_perfil_users` WHERE id_perfil_users = valor1_;
			 
 END LOOP read_loop;
 
						
END$$

DELIMITER;

