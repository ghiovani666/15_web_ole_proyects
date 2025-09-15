import React, { useEffect, useState, } from "react";
import { useIntl, injectIntl } from "react-intl";
import { styled, } from "@mui/material/styles";
import { WithLoandingPanel } from "../../utils/withLoandingPanel";
import { PortletHeader, PortletHeaderToolbar, } from "../../partials/content/Portlet";
import { Button as ButtonDev } from "devextreme-react";
import MenuTreeViewPage from "../../partials/content/TreeView/MenuTreeViewPage";
import { handleErrorMessages, } from "../../components/notify-messages";
import {
  listar_treeview
} from "../../api/roles.api";

const ContentBox = styled("div")(({ theme }) => ({
  margin: "2rem",
  [theme.breakpoints.down("sm")]: { margin: "1rem" }
}));

const RolesPermisosIndexPage = props => {
  // const { accessButton } = props;
  const intl = useIntl();
  const [listaDatosModulos, setListaDatosModulos] = useState([]);
  const [selectedNodos, setSelectedNodos] = useState([]);

  async function listaDatosModuloss() {
    let params = { id_roles: props.detalleRol.id_roles };
    await listar_treeview(params).then(response => {
      setListaDatosModulos(response);
    }).catch(err => {
      handleErrorMessages(intl.formatMessage({ id: "SEGURIDAD.USUARIOS.MESSAGES.INFO" }), err)
    }).finally(() => {

    });
  }

  function grabar(e) {
    let dataResult = selectedNodos[0].selectNodo.map(x => x.IdMenu).join('|');
    if (dataResult) {
      props.agregarPermisos(dataResult);
    }
  }

  function seleccionarNodo(selectNodo, dataAll) {
    setSelectedNodos([{ selectNodo }, { dataAll }]);
  }

  useEffect(() => {
    listaDatosModuloss()
  }, []);

  return (
    <>
      <ContentBox className="analytics clsTituloTreeViewPermiso">

        <PortletHeader
          // title={props.titulo}
          title={props.detalleRol.nombre}
          toolbar={
            <PortletHeaderToolbar>

              <ButtonDev
                icon="save"
                type="default"
                hint={"Grabar"}
                onClick={grabar}
                useSubmitBehavior={true}
                validationGroup="FormEdicion"
              // visible={accessButton.crear ? true : false}
              />
              &nbsp;
              <ButtonDev
                icon="remove"
                type="normal"
                stylingMode="outlined"
                onClick={props.cancelarEdicion}
              />

            </PortletHeaderToolbar>
          }
        />
        <div className={'content-block '}>
          <MenuTreeViewPage
            // modoEdicion={modoEdicionMenu}   
            // menus={employees[0].result}
            menus={listaDatosModulos}
            showCheckBoxesModes={"normal"}
            selectionMode={"multiple"}
            setSelectedNodos={setSelectedNodos}
            seleccionarNodo={seleccionarNodo}
            selectNodesRecursive={true}
          />
        </div>
      </ContentBox>
    </>
  );
}

export default injectIntl(WithLoandingPanel(RolesPermisosIndexPage));

