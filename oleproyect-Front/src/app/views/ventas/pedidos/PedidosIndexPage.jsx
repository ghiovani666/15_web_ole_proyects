import React, { useEffect, useState, } from "react";
import { useIntl, injectIntl } from "react-intl";
import {
  obtener,
  listar_filtro,
  eliminar,
  actualizar_estado_pedido,
  actualizar_estado_devolucion,
  actualizar_comprobante_conforme,

} from "../../../api/pedidos.api";

import PedidosListPage from "./PedidosListPage";
import PedidosDetailsPage from "./PedidosDetailsPage";
import { handleErrorMessages, toastSuccess } from "../../../components/notify-messages";
import Confirm from "../../../components/Confirm";
//1. Permisos
import { WithLoandingPanel } from "../../../utils/withLoandingPanel";
import UseAccesosObjetos from "../../../utils/useAccesosObjetos";

const PedidosIndexPage = props => {
  //1. Permisos.
  const { perfil } = props.useAuth();
  const { accessButton } = UseAccesosObjetos({ perfil, id_menu: 15 });

  const { setLoading } = props;
  const intl = useIntl();
  const [titulo, setTitulo] = useState("Lista de Pedidos");
  const [listarPedidos, setListarPedidos] = useState([]);
  const [toolContadores, setToolContadores] = useState([]);

  const [modoList, setModoList] = useState(false);
  const [modoEdit, setModoEdit] = useState(false);
  const [modoAddImagen, setModoAddImagen] = useState(false);

  const [dataRowEditNew, setDataRowEditNew] = useState({});
  const [isVisible, setIsVisible] = useState(false);
  const [selected, setSelected] = useState({});
  const [isEstado, setIsEstado] = useState(1);

  const editarRegistro = dataRow => {
    const { id_pedido } = dataRow;
    let filtro = { id_pedido: id_pedido };

    openComponet(false, true, false);
    setTitulo("Detalle del Pedido");
    obtenerRegistro(filtro);
  };

  const cancelarEdicion = () => {
    openComponet(true, false, false);
    setTitulo("Listar");
    setDataRowEditNew({});
  };

  async function listarRegistros(values1, values2, values3, isEstado) {
    openComponet(values1, values2, values3);
    setLoading(true);
    setTitulo("Lista de Pedidos");
    await listar_filtro({ estado: isEstado }).then(response => {
      setListarPedidos(response.pedidos);
      setToolContadores(response.contadores);
    }).catch(err => {
      handleErrorMessages(intl.formatMessage({ id: "SEGURIDAD.USUARIOS.MESSAGES.INFO" }), err)
    }).finally(() => {
      setLoading(false);
    });
  }

  async function obtenerRegistro(filtro) {
    let dataRows = await obtener(filtro);
    setDataRowEditNew({ listarDetalle: dataRows, esNuevoRegistro: false });
  }

  async function eliminarRegistro(usuario, confirm) {
    setSelected(usuario);
    setIsVisible(!confirm);
    if (confirm) {
      setLoading(true);
      const { id_pedido } = usuario;
      await eliminar({ id: id_pedido }).then(() => {
        toastSuccess(intl.formatMessage({ id: "SEGURIDAD.USUARIOS.CREAR_USUARIO.MESSAGES.REMOVE.SUCESS" }));
        listarRegistros(true, false, false, isEstado);;// Actualizar de forma normal, permaneciendo en la tabla
      }).catch(err => {
        handleErrorMessages(intl.formatMessage({ id: "COMMON.ACTION.TITULO.ALERTA" }), err);
      }).finally(() => { setLoading(false); });
    }
  }

  async function eliminarListRowTab(selected, confirm) {
    eliminarRegistro(selected, confirm);
  }

  const openComponet = async (list, edit, addImagen) => {
    if (list == true && edit == false && addImagen == false) {
      setModoList(true)
      setModoEdit(false)
      setModoAddImagen(false)
    } else if (list == false && edit == true && addImagen == false) {
      setModoList(false)
      setModoEdit(true)
      setModoAddImagen(false)
    } else if (list == false && edit == false && addImagen == true) {
      setModoList(false)
      setModoEdit(false)
      setModoAddImagen(true)
    }
  };

  async function actualizarEstaPedido(dataRows) {
    setLoading(true);
    await actualizar_estado_pedido(dataRows).then(response => {
      toastSuccess(intl.formatMessage({ id: "COMMON.ACTION.MENSAJE.ACTUALIZADO" }));
      listarRegistros(false, false, false, isEstado);
    }).catch(err => {
      handleErrorMessages(intl.formatMessage({ id: "COMMON.ACTION.TITULO.ALERTA" }), err);
    }).finally(() => { setLoading(false); });
  }

  async function actualizarEstadoDevuelto(dataRows) {
    setLoading(true);
    await actualizar_estado_devolucion(dataRows).then(response => {
      toastSuccess(intl.formatMessage({ id: "COMMON.ACTION.MENSAJE.ACTUALIZADO" }));
      // listarRegistros(false, false, false, isEstado);
    }).catch(err => {
      handleErrorMessages(intl.formatMessage({ id: "COMMON.ACTION.TITULO.ALERTA" }), err);
    }).finally(() => { setLoading(false); });
  }

    async function actualizarComprobanteConforme(dataRows) {
    setLoading(true);
    await actualizar_comprobante_conforme(dataRows).then(response => {
      toastSuccess(intl.formatMessage({ id: "COMMON.ACTION.MENSAJE.ACTUALIZADO" }));
      // listarRegistros(false, false, false, isEstado);
    }).catch(err => {
      handleErrorMessages(intl.formatMessage({ id: "COMMON.ACTION.TITULO.ALERTA" }), err);
    }).finally(() => { setLoading(false); });
  }


  useEffect(() => {
    listarRegistros(true, false, false, isEstado);
  }, [isEstado]);

  return (
    <>
      {modoEdit && (
        <>
          <PedidosDetailsPage
            cancelarEdicion={cancelarEdicion}
            dataRowEditNew={dataRowEditNew}// Obtiene el detalle de los productos al seleccionar
            titulo={titulo}
            accessButton={accessButton}
            actualizarEstaPedido={actualizarEstaPedido}
            actualizarEstadoDevuelto={actualizarEstadoDevuelto}
            actualizarComprobanteConforme={actualizarComprobanteConforme}

          />
        </>
      )}

      {modoList && (
        <>
          <PedidosListPage
            listarPedidos={listarPedidos}
            editarRegistro={editarRegistro}
            titulo={titulo}
            eliminarRegistro={eliminarRegistro}
            accessButton={accessButton}

            toolContadores={toolContadores}
            setIsEstado={setIsEstado}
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

export default injectIntl(WithLoandingPanel(PedidosIndexPage));