// IMPORTS
import React, { useEffect, useState, } from "react";
import { useIntl } from "react-intl";
import { styled, } from "@mui/material/styles";
import Form, {
  Item,
  GroupItem,
  RequiredRule,
  EmailRule,
} from "devextreme-react/form";
import { PortletHeader, PortletHeaderToolbar, } from "../../../partials/content/Portlet";
import Card from "@mui/material/Card";
import { Button as ButtonDev } from "devextreme-react";
import Divider from "@mui/material/Divider";
import { listarEstadoSimple, } from "../../../utils/utils";

export default function SettingsCard(props) {

  const intl = useIntl();
  const [estadoSimple, setEstadoSimple] = useState([]);

  async function cargarCombos() {
    let estadoSimple = listarEstadoSimple();
    setEstadoSimple(estadoSimple);
  }

  // --------------------------------------------
  // STYLED COMPONENTS
  const ContentBox = styled("div")(({ theme }) => ({
    margin: "2rem",
    [theme.breakpoints.down("sm")]: { margin: "1rem" }
  }));

  function grabar(e) {
    let result = e.validationGroup.validate();

    if (result.isValid) {
      props.actualizarUsuario(props.dataRowEditNew);
    }
  }

  useEffect(() => {
    cargarCombos();
  }, []);

  return (
    <Card variant="outlined" sx={{ height: "100%", width: "100%" }}>
      <ContentBox className="analytics">
        <Divider></Divider>

        <PortletHeader
          title={props?.titulo}
          toolbar={
            <PortletHeaderToolbar>
              <ButtonDev
                icon="save"
                type="default"
                hint={"Grabar"}
                onClick={grabar}
                useSubmitBehavior={true}
                validationGroup="FormEdicion"
              />
            </PortletHeaderToolbar>
          }
        />
        <Form
          formData={props.dataRowEditNew}
          id={'editForm'}
          validationGroup="FormEdicion">

          <GroupItem itemType="group" colCount={2} colSpan={2}>
            <Item dataField="avatar" visible={false} />

            <Item
              dataField="username"
              label={{ text: intl.formatMessage({ id: "SEGURIDAD.USUARIOS.CREAR_USUARIO.USERNAME" }) }}
              isRequired={true}
              editorOptions={{
                inputAttr: { style: "text-transform: uppercase" },
              }}
            />
            <Item
              dataField="email"
              label={{ text: intl.formatMessage({ id: "SEGURIDAD.USUARIOS.CREAR_USUARIO.EMAL" }) }}
              isRequired={true}
              colSpan={2}
              editorOptions={{
                inputAttr: { 'style': 'text-transform: uppercase' },
                maxLength: 50
              }}
            >
              <RequiredRule message={intl.formatMessage({ id: "SEGURIDAD.USUARIOS.CREAR_USUARIO.ISREQUIERD" })} />
              <EmailRule message={intl.formatMessage({ id: "SEGURIDAD.USUARIOS.CREAR_USUARIO.EMAL.INVALID" })} />
            </Item>

            <Item
              dataField="password"
              label={{ text: intl.formatMessage({ id: "SEGURIDAD.USUARIOS.CREAR_USUARIO.PASSWORD" }) }}
              editorOptions={{
                maxLength: 50,
                inputAttr: { 'style': 'text-transform: uppercase' },
                mode: "password",
                showClearButton: true,
              }}
            />

            <Item
              dataField="Activo"
              label={{ text: intl.formatMessage({ id: "SEGURIDAD.USUARIOS.CREAR_USUARIO.ESTADO" }) }}
              editorType="dxSelectBox"
              editorOptions={{
                items: estadoSimple,
                valueExpr: "Valor",
                displayExpr: "Descripcion",
              }}
            />

          </GroupItem>
        </Form>
      </ContentBox>
    </Card>
  );
}
