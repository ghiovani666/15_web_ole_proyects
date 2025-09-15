import React, { useEffect, useState, } from "react";
import { useIntl, injectIntl } from "react-intl";
import {
  obtener,
  listar,
  crear,
  agregar_permisos,
  actualizar,
  eliminar,
} from "../../api/roles.api";

import RolesListPage from "./RolesListPage";
import RolesEditPage from "./RolesEditPage";
import { handleErrorMessages, toastSuccess } from "../../components/notify-messages";
import Confirm from "../../components/Confirm";
import RolesPermisosIndexPage from "./RolesPermisosIndexPage";
import { isNotEmpty, } from "../../utils/utils";
//1. Permisos
import { WithLoandingPanel } from "../../utils/withLoandingPanel";
import UseAccesosObjetos from "../../utils/useAccesosObjetos";

const RolesIndexPage = props => {
  //1. Permisos.
  const { perfil } = props.useAuth();
  const { accessButton } = UseAccesosObjetos({ perfil, id_menu: 22 });

  const { setLoading } = props;
  const intl = useIntl();
  const [titulo, setTitulo] = useState("Lista de Roles");
  const [listarUsuario, setListarUsuario] = useState([]);
  const [dataRowEditNew, setDataRowEditNew] = useState({});
  const [isVisible, setIsVisible] = useState(false);
  const [selected, setSelected] = useState({});
  const [detalleRol, setDetalleRol] = useState([]);

  const [modoNavEdit, setModoNavEdit] = useState(false);
  const [modoNavList, setModoNavList] = useState(false);
  const [modoNavPermiso, setModoNavPermiso] = useState(false);

  const nuevoRegistro = () => {

    setModoNavEdit(true);
    setModoNavList(false);
    setModoNavPermiso(false);

    let dataState = { Activo: "S" };
    setDataRowEditNew({ ...dataState, esNuevoRegistro: true });
    setTitulo("Nuevo");

  };

  const editarRegistro = dataRow => {
    setModoNavEdit(true);
    setModoNavList(false);
    setModoNavPermiso(false);

    const { id_roles: id_usuario } = dataRow;
    let filtro = { id: id_usuario };

    setTitulo("Editar");
    obtenerRegistro(filtro);
  };

  const cancelarEdicion = () => {

    setModoNavEdit(false);
    setModoNavList(true);
    setModoNavPermiso(false);

    setTitulo("Lista de Roles");
    setDataRowEditNew({});
  };

  const asignarPemisos = dataRow => {
    setModoNavEdit(false);
    setModoNavList(false);
    setModoNavPermiso(true);//treview

    const { id_roles, nombre } = dataRow;
    let filtro = { id_roles: id_roles, nombre: nombre };
    setTitulo("Editar");
    //jorge
    setDetalleRol(filtro);
  };


  async function agregarPermisos(listIdMenus) {
    setLoading(true);
    let params = { id_menu: listIdMenus, id_roles: detalleRol.id_roles };
    await agregar_permisos(params).then(response => {
      if (response) toastSuccess(intl.formatMessage({ id: "COMMON.ACTION.MENSAJE.REGISTRO" }));

      setModoNavEdit(false);
      setModoNavList(true);
      setModoNavPermiso(false);
      listarRegistros();

    }).catch(err => {
      handleErrorMessages(intl.formatMessage({ id: "COMMON.ACTION.TITULO.ALERTA" }), err);
    }).finally(() => { setLoading(false); });
  }

  async function agregarRegistro(usuarios) {
    setLoading(true);
    const { id_roles, nombre, Activo, } = usuarios;
    let params = {
      id_roles: id_roles
      , nombre: isNotEmpty(nombre) ? nombre.toUpperCase() : ""
      , Activo: Activo

    };
    await crear(params).then(response => {
      if (response) toastSuccess(intl.formatMessage({ id: "COMMON.ACTION.MENSAJE.REGISTRO" }));

      setModoNavEdit(false);
      setModoNavList(true);
      setModoNavPermiso(false);

      listarRegistros();
    }).catch(err => {
      handleErrorMessages(intl.formatMessage({ id: "COMMON.ACTION.TITULO.ALERTA" }), err);
    }).finally(() => { setLoading(false); });
  }

  async function actualizarUsuario(usuarios) {
    setLoading(true);
    const { id_roles, nombre, Activo, } = usuarios;
    let params = {
      id: id_roles
      , nombre: isNotEmpty(nombre) ? nombre.toUpperCase() : ""
      , Activo: Activo
    };

    await actualizar(params).then(response => {
      toastSuccess(intl.formatMessage({ id: "COMMON.ACTION.MENSAJE.ACTUALIZADO" }));

      setModoNavEdit(false);
      setModoNavList(true);
      setModoNavPermiso(false)

      listarRegistros();
    }).catch(err => {
      handleErrorMessages(intl.formatMessage({ id: "COMMON.ACTION.TITULO.ALERTA" }), err);
    }).finally(() => { setLoading(false); });
  }

  async function listarRegistros() {

    setModoNavEdit(false);
    setModoNavList(true);
    setModoNavPermiso(false)

    setLoading(true);
    setTitulo("Lista de Roles");
    await listar().then(response => {
      setListarUsuario(response);
    }).catch(err => {
      handleErrorMessages(intl.formatMessage({ id: "SEGURIDAD.USUARIOS.MESSAGES.INFO" }), err)
    }).finally(() => {

      console.log('%c [test]-161', 'font-size:13px; background:pink; color:#bf2c9f;', )
      setLoading(false);
    });
  }

  async function obtenerRegistro(filtro) {
    const { id: id_usuario } = filtro;
    console.log('%c [test]-168', 'font-size:13px; background:pink; color:#bf2c9f;', id_usuario)
    setLoading(true);
    if (id_usuario) {
      let usuarios = await obtener({ id: id_usuario }).finally(() => {
        
        console.log('%c [test]-172', 'font-size:13px; background:pink; color:#bf2c9f;', )
        setLoading(false); });
      setDataRowEditNew({ ...usuarios[0], esNuevoRegistro: false });
    }
  }

  async function eliminarRegistro(usuario, confirm) {
    setSelected(usuario);
    setIsVisible(!confirm);
    if (confirm) {
      setLoading(true);
      const { id_roles } = usuario;
      await eliminar({ id: id_roles }).then(() => {
        toastSuccess(intl.formatMessage({ id: "SEGURIDAD.USUARIOS.CREAR_USUARIO.MESSAGES.REMOVE.SUCESS" }));
        listarRegistros();
      }).catch(err => {
        handleErrorMessages(intl.formatMessage({ id: "COMMON.ACTION.TITULO.ALERTA" }), err);
      }).finally(() => { setLoading(false); });
      listarRegistros();
    }
  }

  async function eliminarListRowTab(selected, confirm) {
    eliminarRegistro(selected, confirm);
  }

  useEffect(() => {
    listarRegistros();
  }, []);

  return (
    <>

      {modoNavPermiso && (
        <>
          <RolesPermisosIndexPage
            cancelarEdicion={cancelarEdicion}
            agregarPermisos={agregarPermisos}
            detalleRol={detalleRol}
            accessButton={accessButton}
          />
        </>
      )}

      {modoNavEdit && (
        <>
          <RolesEditPage
            cancelarEdicion={cancelarEdicion}
            dataRowEditNew={dataRowEditNew}
            actualizarUsuario={actualizarUsuario}
            agregarRegistro={agregarRegistro}
            titulo={titulo}
            accessButton={accessButton}
          />
        </>
      )}

      {modoNavList && (
        <>
          <RolesListPage
            listarUsuario={listarUsuario}
            asignarPemisos={asignarPemisos}
            editarRegistro={editarRegistro}
            titulo={titulo}
            eliminarRegistro={eliminarRegistro}
            nuevoRegistro={nuevoRegistro}
            accessButton={accessButton}
          />
        </>
      )}

      <Confirm
        message={intl.formatMessage({ id: "SEGURIDAD.USUARIOS.CREAR_USUARIO.ALERT.REMOVE" })}
        isVisible={isVisible}
        setIsVisible={setIsVisible}
        // setInstance={setInstance}
        onConfirm={() => eliminarListRowTab(selected, true)}
        title={intl.formatMessage({ id: "SEGURIDAD.USUARIOS.CREAR_USUARIO.CONFIRM.TITLE" })}
        confirmText={intl.formatMessage({ id: "SEGURIDAD.USUARIOS.CREAR_USUARIO.CONFIRM.CONFIRM.TEXT" })}
        cancelText={intl.formatMessage({ id: "SEGURIDAD.USUARIOS.CREAR_USUARIO.CONFIRM.CANCEL.TEXT" })}
      />


    </>
  );
}

export default injectIntl(WithLoandingPanel(RolesIndexPage));