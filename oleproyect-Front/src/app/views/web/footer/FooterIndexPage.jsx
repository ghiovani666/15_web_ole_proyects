import React, { useEffect, useState, } from "react";
import { useIntl, injectIntl } from "react-intl";
import {
  obtener,
  actualizar,
} from "../../../api/web_footer.api";
import FooterEditPage from "./FooterEditPage";
import { handleErrorMessages, toastSuccess } from "../../../components/notify-messages";
//1. Permisos
import { WithLoandingPanel } from "../../../utils/withLoandingPanel";
import UseAccesosObjetos from "../../../utils/useAccesosObjetos";
import ModalDocumentIndexPage from "../../../partials/components/modal_footer/ModalDocumentIndexPage";

const FooterIndexPage = props => {
  //1. Permisos.
  const { perfil } = props.useAuth();
  const { accessButton } = UseAccesosObjetos({ perfil, id_menu: 34 });

  const { setLoading } = props;
  const intl = useIntl();
  const [titulo, setTitulo] = useState("Descripción del Footer");
  const [dataRowEditNew, setDataRowEditNew] = useState({});
  const [visibleModalFooter, setVisibleModalFooter] = useState(false);
  const [idFooterTerminos, setIdFooterTerminos] = useState(0);

  async function actualizarFooter(dataRow) {
    setLoading(true);
    let params = {
      ...dataRow
      , Activo: 'S'
    };
    await actualizar(params).then(response => {
      toastSuccess(intl.formatMessage({ id: "COMMON.ACTION.MENSAJE.ACTUALIZADO" }));
    }).catch(err => {
      handleErrorMessages(intl.formatMessage({ id: "COMMON.ACTION.TITULO.ALERTA" }), err);
    }).finally(() => { setLoading(false); });
  }

  async function obtenerRegistro() {
    setLoading(true);
    await obtener({ id: 1 }).then(response => { //response: Sale 1 como resultado
      setDataRowEditNew({ ...response[0], esNuevoRegistro: false });
    }).catch(err => {
      handleErrorMessages(intl.formatMessage({ id: "COMMON.ACTION.TITULO.ALERTA" }), err);
    }).finally(() => { setLoading(false); });
  }

  const modalOpenDocument = (selected) => {
    const { id_footer_terminos } = selected;
    setIdFooterTerminos(id_footer_terminos)
    setVisibleModalFooter(true);//Abre el modal
  };

  useEffect(() => {
    obtenerRegistro();
  }, []);

  return (
    <>
      <FooterEditPage
        dataRowEditNew={dataRowEditNew}
        actualizarFooter={actualizarFooter}
        titulo={titulo}
        accessButton={accessButton}
        modalOpenDocument={modalOpenDocument}
      />

      {/*** PopUp -> 0 lista de perfiles ****/}
      {visibleModalFooter && (
        <ModalDocumentIndexPage
          idFooterTerminos={idFooterTerminos}
          selectData={null}
          showPopup={{ isVisiblePopUp: visibleModalFooter, setisVisiblePopUp: setVisibleModalFooter }}
          cancelarEdicion={() => setVisibleModalFooter(false)}
          selectionMode={"row"}
        />
      )}

    </>
  );
}

export default injectIntl(WithLoandingPanel(FooterIndexPage));