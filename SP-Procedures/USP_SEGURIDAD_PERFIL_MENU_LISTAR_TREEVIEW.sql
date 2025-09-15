DROP PROCEDURE
IF
	EXISTS USP_SEGURIDAD_PERFIL_MENU_LISTAR_TREEVIEW;

DELIMITER $$
CREATE PROCEDURE USP_SEGURIDAD_PERFIL_MENU_LISTAR_TREEVIEW ( IN id_roles_ INT ) BEGIN
	-- 1. ELIMINA TODA LA TABLA PARA SER LLENADA NUEVAMENTE
	DELETE FROM datatreeview;

	INSERT INTO datatreeview ( IdMenu, Menu, Icon, Nivel, Orden, Activo, selected, Expanded ) 
	SELECT
	 SME.id_menu AS IdMenu,
		-- SM.id_modulo AS id_modulo,
		SM.nombre AS Menu,
		'activefolder' AS Icon,
		0 AS Nivel,
		0 AS Orden,
		SM.Activo,
		CASE WHEN SM.id_modulo = 1 THEN 1 ELSE 0 END AS selected,
		1 AS expanded 
	  FROM sistema_menu SME  LEFT JOIN sistema_modulo SM ON  SME.id_modulo = SM.id_modulo 
	 	 WHERE SM.id_modulo NOT IN (4,5)
	
	UNION ALL
	
	SELECT
		SM.id_modulo AS IdMenu,
		SM.nombre AS Menu,
		'activefolder' AS Icon,
		0 AS Nivel,
		0 AS Orden,
		SM.Activo,
		CASE WHEN SM.id_modulo = 1 THEN 1 ELSE 0 END AS selected,
		1 AS expanded 
	FROM sistema_modulo SM
	 WHERE SM.id_modulo NOT IN (1,2,3);

	-- ============ NIVEL 1
	INSERT INTO datatreeview ( IdMenu, IdMenuPadre,id_menu, Menu, Icon, Nivel, Orden, Activo, selected, IsNew, DataProtecion ) 
	SELECT
		SME.id_menu AS IdMenu
		,SM.id_modulo AS IdMenuPadre
		,SME.id_menu
		,SME.nombre,
		'activefolder' AS Icon,
		1 AS Nivel,
		0 AS Orden,
		SME.Activo,
		0 AS selected,
		0 AS IsNew,
		0 AS DataProtecion 
	FROM sistema_modulo SM LEFT JOIN sistema_menu SME ON SM.id_modulo = SME.id_modulo 
		WHERE SME.id_modulo <> '';
		-- ============ NIVEL 2 - OBJETOS
	INSERT INTO datatreeview ( IdMenu, IdMenuPadre,id_menu, Menu, Icon, Nivel, Orden, Activo, IdObjeto, selected, IsNew ) 
	
	SELECT
	T.IdMenu,
	T.IdMenuPadre,
	T.id_menu,
	SO.nombre,
	T.Icon,
	T.Nivel,
	T.Orden,
	T.Activo,
	T.id_objetos,
	T.selected,
	T.IsNew 
	FROM
		(
		SELECT
			CONCAT(SME.id_menu,SMO.id_objetos) AS IdMenu
			,SME.id_menu AS IdMenuPadre
			,SME.id_menu,
			'activefolder' AS Icon,
			2 AS Nivel,
			0 AS Orden,
			SMO.Activo,
			SMO.id_objetos,
		  CASE WHEN SMO.selected = 1 THEN 1 ELSE 0 
			END AS selected,
			0 AS IsNew 
		FROM
			sistema_modulo SM
			INNER JOIN sistema_menu SME ON SM.id_modulo = SME.id_modulo
			INNER JOIN sistema_menu_objetos SMO ON SME.id_menu = SMO.id_menu 

		) AS T
		LEFT JOIN sistema_objetos SO ON T.id_objetos = SO.id_objetos;
		
		-- ========= RESULTADO
	SELECT
		TD.IdMenu,
		TD.IdMenuPadre,
		TD.IdObjeto,
		TD.Menu,
		TD.Icon,
		TD.Nivel,
		TD.Orden,
	  CASE WHEN TD.IdMenu = SRM.id_menu THEN 1 ELSE 0 END AS selected,
		TD.Expanded,
		TD.IsNew,
		TD.DataProtecion,
		TD.Activo 
	FROM
		datatreeview TD
		LEFT JOIN seguridad_roles_menu SRM ON TD.IdMenu = SRM.id_menu 
		AND SRM.id_roles = id_roles_ 
	WHERE
		TD.Menu <> '';-- drop table datatreeview;
 

END $$ 
/*
 El datatreeview los utilizamamos para la coleccion de los permiso:
	USP_ADMINISTRACION_PERFIL_LISTAR
*/

CALL USP_SEGURIDAD_PERFIL_MENU_LISTAR_TREEVIEW (1);