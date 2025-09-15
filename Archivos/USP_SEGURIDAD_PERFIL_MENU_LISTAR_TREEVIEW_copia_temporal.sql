DROP PROCEDURE
IF
	EXISTS USP_SEGURIDAD_PERFIL_MENU_LISTAR_TREEVIEW;

DELIMITER $$
CREATE PROCEDURE USP_SEGURIDAD_PERFIL_MENU_LISTAR_TREEVIEW ( IN id_roles_ INT ) BEGIN
	CREATE TEMPORARY TABLE DataTreeView (
		IdMenu VARCHAR ( 50 ),
		IdMenuPadre VARCHAR ( 50 ),
		IdObjeto VARCHAR ( 50 ),
		Menu VARCHAR ( 100 ),
		Icon VARCHAR ( 20 ),
		Nivel INT,
		Orden INT,
		selected BIT,
		Expanded BIT,
		IsNew BIT,
		DataProtecion BIT,
		Activo CHAR ( 1 ) 
	);-- ============ NIVEL 0
	INSERT INTO DataTreeView ( IdMenu, Menu, Icon, Nivel, Orden, Activo, selected, Expanded ) SELECT
	SM.id_modulo AS IdMenu,
	SM.nombre AS Menu,
	'activefolder' AS Icon,
	0 AS Nivel,
	0 AS Orden,
	SM.Activo,
	CASE
			
			WHEN SM.id_modulo = 1 THEN
			1 ELSE 0 
		END AS selected,
		1 AS expanded 
	FROM
		sistema_modulo SM;-- ============ NIVEL 1
	INSERT INTO DataTreeView ( IdMenu, IdMenuPadre, Menu, Icon, Nivel, Orden, Activo, selected, IsNew, DataProtecion ) SELECT
	CONCAT( SM.id_modulo, SME.id_menu ) AS IdMenu --  IdMenu
	,
	SM.id_modulo AS IdMenuPadre -- IdMenuPadre
	,
	SME.nombre,
	'activefolder' AS Icon,
	1 AS Nivel,
	0 AS Orden,
	SME.Activo,
	0 AS selected,
	0 AS IsNew,
	0 AS DataProtecion 
	FROM
		sistema_modulo SM
		LEFT JOIN sistema_menu SME ON SM.id_modulo = SME.id_modulo 
	WHERE
		SME.id_modulo <> '';-- ============ NIVEL 2 - OBJETOS
	INSERT INTO DataTreeView ( IdMenu, IdMenuPadre, Menu, Icon, Nivel, Orden, Activo, IdObjeto, selected, IsNew ) SELECT
	T.IdMenu,
	T.IdMenuPadre,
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
			CONCAT( SM.id_modulo, SME.id_menu, SMO.id_objetos ) AS IdMenu -- ,CONCAT(SM.id_modulo ,SME.id_menu) AS IdMenuPadre
			,
			SME.id_menu AS IdMenuPadre,
			'activefolder' AS Icon,
			2 AS Nivel,
			0 AS Orden,
			SMO.Activo,
			SMO.id_objetos,
		CASE
				
				WHEN SMO.selected = 1 THEN
				1 ELSE 0 
			END AS selected,
			0 AS IsNew 
		FROM
			sistema_modulo SM
			INNER JOIN sistema_menu SME ON SM.id_modulo = SME.id_modulo
			INNER JOIN sistema_menu_objetos SMO ON SME.id_menu = SMO.id_menu 
		) AS T
		LEFT JOIN sistema_objetos SO ON T.id_objetos = SO.id_objetos;
	SELECT
		TD.IdMenu,
		TD.IdMenuPadre,
		TD.IdObjeto,
		TD.Menu,
		TD.Icon,
		TD.Nivel,
		TD.Orden,
	CASE
			
			WHEN TD.IdMenu = SRM.id_menu THEN
			1 ELSE 0 
		END AS selected,
		TD.Expanded,
		TD.IsNew,
		TD.DataProtecion,
		TD.Activo 
	FROM
		DataTreeView TD
		LEFT JOIN seguridad_roles_menu SRM ON TD.IdMenu = SRM.id_menu 
		AND SRM.id_roles = id_roles_ 
	WHERE
		TD.Menu <> '';-- drop table DataTreeView;
	DROP TEMPORARY TABLE DataTreeView;

END $$ 


CALL USP_SEGURIDAD_PERFIL_MENU_LISTAR_TREEVIEW (1);