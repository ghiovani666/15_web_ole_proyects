import React, { useEffect, useState, } from "react";
import { useIntl, injectIntl } from "react-intl";
import {
  obtener,
  listar,
  crear,
  actualizar,
  eliminar,
} from "../../api/producto_categoria.api";

import {
  // listar as listar_sub,
  crear as crear_sub,
  actualizar as actualizar_sub,
  eliminar as eliminar_sub,
} from "../../api/producto_categoria_sub.api";


import CategoriaListPage from "./CategoriaListPage";

import { handleErrorMessages, toastSuccess } from "../../components/notify-messages";
import Confirm from "../../components/Confirm";
//1. Permisos
import { WithLoandingPanel } from "../../utils/withLoandingPanel";
import UseAccesosObjetos from "../../utils/useAccesosObjetos";


const CategoriaIndexPage = props => {
  //1. Permisos.
  const { perfil } = props.useAuth();
  const { accessButton } = UseAccesosObjetos({ perfil, id_menu: 17 });

  const { setLoading } = props;
  const intl = useIntl();
  const [titulo, setTitulo] = useState(null);
  const [listarCategorias, setListarCategorias] = useState([]);
  const [modoEdicion, setModoEdicion] = useState(false);
  const [dataRowEditNew, setDataRowEditNew] = useState({});
  const [isVisible, setIsVisible] = useState(false);
  const [selected, setSelected] = useState({});

  const nuevoRegistro = () => {
    let dataState = { Activo: "S" };
    setDataRowEditNew({ ...dataState, esNuevoRegistro: true });
    setTitulo("Nuevo");
    setModoEdicion(true);
  };

  const editarRegistro = dataRow => {
    const { id_producto_categoria: id_usuario } = dataRow;
    let filtro = { id: id_usuario };
    setModoEdicion(true);
    setTitulo("Editar");
    obtenerRegistro(filtro);
  };

  async function agregarCategoria(dataRow) {
    setLoading(true);
    const { nombre, } = dataRow;
    let params = {
      nombre: nombre
      , Activo: "S"

    };
    await crear(params).then(response => {
      if (response) toastSuccess(intl.formatMessage({ id: "COMMON.ACTION.MENSAJE.REGISTRO" }));
      setModoEdicion(false);
      listarRegistros();
    }).catch(err => {
      handleErrorMessages(intl.formatMessage({ id: "COMMON.ACTION.TITULO.ALERTA" }), err);
    }).finally(() => { setLoading(false); });
  }

  async function actualizarCategoria(dataRow) {
    setLoading(true);
    const { id_producto_categoria, nombre, } = dataRow;
    let params = {
      id: id_producto_categoria
      , nombre: nombre
      , Activo: "S"
    };

    await actualizar(params).then(response => {
      toastSuccess(intl.formatMessage({ id: "COMMON.ACTION.MENSAJE.ACTUALIZADO" }));
      setModoEdicion(false);
      //listarRegistros();
    }).catch(err => {
      handleErrorMessages(intl.formatMessage({ id: "COMMON.ACTION.TITULO.ALERTA" }), err);
    }).finally(() => { setLoading(false); });
  }

  async function listarRegistros() {
    setLoading(true);
    setTitulo("Categorías");
    await listar().then(response => {
      setListarCategorias(response);
    }).catch(err => {
      handleErrorMessages(intl.formatMessage({ id: "SEGURIDAD.USUARIOS.MESSAGES.INFO" }), err)
    }).finally(() => {
      setLoading(false);
    });
  }

  async function obtenerRegistro(filtro) {
    const { id: id_usuario } = filtro;
    if (id_usuario) {
      let usuarios = await obtener({ id: id_usuario });
      setDataRowEditNew({ ...usuarios[0], esNuevoRegistro: false });
    }
  }

  async function eliminarRegistro(dataRow) {
    setLoading(true);
    const { id_producto_categoria, } = dataRow;
    let params = { id: id_producto_categoria };
    await eliminar(params).then(response => {
      toastSuccess(intl.formatMessage({ id: "COMMON.ACTION.DELETE" }));
      setModoEdicion(false);
      //listarRegistros();
    }).catch(err => {
      handleErrorMessages(intl.formatMessage({ id: "COMMON.ACTION.TITULO.ALERTA" }), err);
    }).finally(() => { setLoading(false); });
  }

  //****************** TABLA DE SUB CATEGORIAS******************* */
  async function registrarSubCategoria(dataRow) {

    setLoading(true);
    const { nombre, id_producto_categoria, } = dataRow;
    let params = {
      id_producto_categoria: id_producto_categoria
      , nombre: nombre
      , Activo: "S"

    };
    await crear_sub(params).then(response => {
      if (response) toastSuccess(intl.formatMessage({ id: "COMMON.ACTION.MENSAJE.REGISTRO" }));
      setModoEdicion(false);
      // listarRegistros();
    }).catch(err => {
      handleErrorMessages(intl.formatMessage({ id: "COMMON.ACTION.TITULO.ALERTA" }), err);
    }).finally(() => { setLoading(false); });

  }

  async function actualizarSubCategoria(dataRow) {
    setLoading(true);
    const { id_producto_categoria_sub, nombre, } = dataRow;
    let params = {
      id: id_producto_categoria_sub
      , nombre: nombre
      , Activo: "S"
    };

    await actualizar_sub(params).then(response => {
      toastSuccess(intl.formatMessage({ id: "COMMON.ACTION.MENSAJE.ACTUALIZADO" }));
      setModoEdicion(false);
      //listarRegistros();
    }).catch(err => {
      handleErrorMessages(intl.formatMessage({ id: "COMMON.ACTION.TITULO.ALERTA" }), err);
    }).finally(() => { setLoading(false); });

  }
  async function eliminarSubCategoria(dataRow) {
    setLoading(true);
    const { id_producto_categoria_sub } = dataRow;
    let params = { id: id_producto_categoria_sub };

    await eliminar_sub(params)
      .then(response => {
        console.log('Respuesta exitosa:', response);
        toastSuccess(intl.formatMessage({ id: "COMMON.ACTION.DELETE" }));
        setModoEdicion(false);
      })
      .catch(err => {
        // VERIFICAR LA ESTRUCTURA COMPLETA DEL ERROR
        console.log('Error completo:', err);
        console.log('Datos de respuesta:', err.response);

        // Capturar el mensaje específico del backend
        if (err.response && err.response.data && err.response.data.message) {
          // Usar el mensaje específico del backend
          handleErrorMessages(
            intl.formatMessage({ id: "COMMON.ACTION.TITULO.ALERTA" }),
            err// ← Este es el mensaje de Laravel
          );
        } else if (err.message) {
          // Mensaje genérico de error de red
          handleErrorMessages(
            intl.formatMessage({ id: "COMMON.ACTION.TITULO.ALERTA" }),
            err
          );
        } else {
          // Mensaje por defecto
          handleErrorMessages(
            intl.formatMessage({ id: "COMMON.ACTION.TITULO.ALERTA" }),
            'Error al eliminar la subcategoría'
          );
        }
      })
      .finally(() => {
        setLoading(false);
      });
  }

  useEffect(() => {
    listarRegistros();
  }, []);

  return (
    <>

      {!modoEdicion && (
        <>
          <CategoriaListPage
            titulo={titulo}
            accessButton={accessButton}
            // TABLA DE CATEGORIAS
            listarCategorias={listarCategorias}
            agregarCategoria={agregarCategoria}
            actualizarCategoria={actualizarCategoria}
            eliminarRegistro={eliminarRegistro}
            // TABLA DE SUB CATEGORIAS
            registrarSubCategoria={registrarSubCategoria}
            actualizarSubCategoria={actualizarSubCategoria}
            eliminarSubCategoria={eliminarSubCategoria}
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

export default injectIntl(WithLoandingPanel(CategoriaIndexPage));