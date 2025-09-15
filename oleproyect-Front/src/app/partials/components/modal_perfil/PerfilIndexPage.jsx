import React, { useEffect, useState } from "react";
import { useIntl, injectIntl } from "react-intl";
import PropTypes from "prop-types";
import { styled } from '@mui/material/styles';
import Dialog from '@mui/material/Dialog';
import DialogTitle from '@mui/material/DialogTitle';
import DialogContent from '@mui/material/DialogContent';
import IconButton from '@mui/material/IconButton';
import CloseIcon from '@mui/icons-material/Close';
import Confirm from "../../../components/Confirm";
import {
  obtener,
  obtener_lista,
  obtener_check,
  obtener_eliminar,
  eliminar_multiple,
  obtener_asignar,
} from "../../../api/perfiles.api";

import { handleErrorMessages, toastSuccess } from "../../../components/notify-messages";
import { WithLoandingPanel } from "../../../utils/withLoandingPanel";

import PerfilListPage from "./PerfilListPage";
import PerfilSelectPage from "./PerfilSelectPage";

const BootstrapDialog = styled(Dialog)(({ theme }) => ({
  '& .MuiDialogContent-root': {
    padding: theme.spacing(2),
  },
  '& .MuiDialogActions-root': {
    padding: theme.spacing(1),
  },
}));

const PerfilIndexPage = (props) => {

  const { setLoading } = props;
  const intl = useIntl();
  const [titulo, setTitulo] = useState("Lista de Materiales");
  const [listarDatos, setListarDatos] = useState([]);
  const [listarDatosSeleccionados, setListarDatosSeleccionados] = useState([]);
  const [modoEdicion, setModoEdicion] = useState(false);
  const [dataRowEditNew, setDataRowEditNew] = useState({});
  const [isVisible, setIsVisible] = useState(false);
  const [selected, setSelected] = useState({});

  const registrarPerfil = async (IdsPerfiles) => {
    if (IdsPerfiles) {
      let params = { id_perfil: IdsPerfiles, id_usuario: props.idUsuario };
      await obtener_asignar(params).then(response => {
        if (response) toastSuccess(intl.formatMessage({ id: "COMMON.ACTION.MENSAJE.REGISTRO" }));
        setModoEdicion(false);
        listarRegistros();
      }).catch(err => {
        handleErrorMessages(intl.formatMessage({ id: "COMMON.ACTION.TITULO.ALERTA" }), err);
      }).finally(() => { setLoading(false); });
    }
  }

  const eliminarPerfilMultiple = async (IdsPerfiles) => {
    if (IdsPerfiles) {
      let params = { id_perfil: IdsPerfiles };
      await eliminar_multiple(params).then(response => {
        if (response) toastSuccess(intl.formatMessage({ id: "COMMON.ACTION.MENSAJE.REGISTRO" }));
        setModoEdicion(false);
        listarRegistros();
      }).catch(err => {
        handleErrorMessages(intl.formatMessage({ id: "COMMON.ACTION.TITULO.ALERTA" }), err);
      }).finally(() => { setLoading(false); });
    }
  }

  const handleClose = () => {
    props.showPopup.setisVisiblePopUp(!props.showPopup.isVisiblePopUp)
  };

  async function listarRegistros() {
    setLoading(true);
    setTitulo("Lista de Perfiles");

    let listaDatos = await await obtener_check({ id_usuario: props.idUsuario }).finally(() => { setLoading(false); });
    let listaDatosSeleccionados = await obtener_lista({ id_usuario: props.idUsuario }).finally(() => { setLoading(false); });
    setListarDatos(listaDatos)
    setListarDatosSeleccionados(listaDatosSeleccionados)
  }

  async function eliminarRegistro(usuario, confirm) {
    setSelected(usuario);
    setIsVisible(!confirm);
    if (confirm) {
      setLoading(true);
      const { id_perfil_users } = usuario;
      await obtener_eliminar({ id: id_perfil_users }).then(() => {
        toastSuccess(intl.formatMessage({ id: "SEGURIDAD.USUARIOS.CREAR_USUARIO.MESSAGES.REMOVE.SUCESS" }));
        listarRegistros();
      }).catch(err => {
        handleErrorMessages(intl.formatMessage({ id: "COMMON.ACTION.TITULO.ALERTA" }), err);
      }).finally(() => { setLoading(false); });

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
      <BootstrapDialog
        onClose={handleClose}
        aria-labelledby="customized-dialog-title"
        open={props.showPopup.isVisiblePopUp}
      >
        <DialogTitle sx={{ m: 0, p: 2 }} id="customized-dialog-title">
          Lista de Perfiles
        </DialogTitle>
        <IconButton
          aria-label="close"
          onClick={handleClose}
          sx={(theme) => ({
            position: 'absolute',
            right: 8,
            top: 8,
            color: theme.palette.grey[500],
          })}
        >
          <CloseIcon />
        </IconButton>
        <DialogContent dividers>

          {modoEdicion && (
            <>
              <PerfilSelectPage
                listarDatos={listarDatos}
                titulo={titulo}
                registrarPerfil={registrarPerfil}
                selectData={props.selectData}
                showPopup={props.showPopup}
                setModoEdicion={setModoEdicion}
              />
            </>
          )}


          {!modoEdicion && (
            <>
              <PerfilListPage
                listarDatos={listarDatosSeleccionados}
                titulo={titulo}
                selectData={props.selectData}
                showPopup={props.showPopup}
                setModoEdicion={setModoEdicion}
                eliminarRegistro={eliminarRegistro}
                eliminarPerfilMultiple={eliminarPerfilMultiple}

              />

            </>
          )}


        </DialogContent>
      </BootstrapDialog>


      <Confirm
        message={intl.formatMessage({ id: "SEGURIDAD.USUARIOS.CREAR_USUARIO.ALERT.REMOVE" })}
        isVisible={isVisible}
        setIsVisible={setIsVisible}
        onConfirm={() => eliminarListRowTab(selected, true)}
        title={intl.formatMessage({ id: "SEGURIDAD.USUARIOS.CREAR_USUARIO.CONFIRM.TITLE" })}
        confirmText={intl.formatMessage({ id: "SEGURIDAD.USUARIOS.CREAR_USUARIO.CONFIRM.CONFIRM.TEXT" })}
        cancelText={intl.formatMessage({ id: "SEGURIDAD.USUARIOS.CREAR_USUARIO.CONFIRM.CANCEL.TEXT" })}
      />

    </>
  );
};

PerfilIndexPage.propTypes = {
  showButton: PropTypes.bool,
  selectionMode: PropTypes.string,
  uniqueId: PropTypes.string,
  contratista: PropTypes.string,
  isContratista: PropTypes.string,
  isControlarAsistencia: PropTypes.string
};
PerfilIndexPage.defaultProps = {
  showButton: false,
  selectionMode: "row", //['multiple', 'row','single]
  uniqueId: "PerfilIndexPage",
  contratista: "",
  isContratista: "",
  isControlarAsistencia: ""
};
export default injectIntl(WithLoandingPanel(PerfilIndexPage));
