import React, { useEffect, useState, } from "react";
import { useIntl } from "react-intl";
import { styled, } from "@mui/material/styles";
import Form, {
  Item,
  GroupItem,
  RequiredRule,
  EmailRule,
} from "devextreme-react/form";
import { PortletHeader, PortletHeaderToolbar, } from "../../partials/content/Portlet";
import { Button as ButtonDev } from "devextreme-react";
import { listarEstadoSimple, } from "../../utils/utils";
import { SimpleCard, } from "app/components";
// STYLED COMPONENTS
const ContentBox = styled("div")(({ theme }) => ({
  margin: "2rem",
  [theme.breakpoints.down("sm")]: { margin: "1rem" }
}));

const UsuarioEditPage = props => {
  const { accessButton } = props;
  const intl = useIntl();
  const [estadoSimple, setEstadoSimple] = useState([]);

  async function cargarCombos() {
    let estadoSimple = listarEstadoSimple();
    setEstadoSimple(estadoSimple);
  }

  function grabar(e) {
    let result = e.validationGroup.validate();
    if (result.isValid) {
      if (props.dataRowEditNew.esNuevoRegistro) {
        props.agregarUsuario(props.dataRowEditNew);
      } else {
        props.actualizarUsuario(props.dataRowEditNew);
      }
    }
  }

  useEffect(() => {
    cargarCombos();
  }, []);

  return (
    <>
      <ContentBox className="analytics">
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
                visible={accessButton.crear ? true : false}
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
        <SimpleCard>
          <Form
            formData={props.dataRowEditNew}
            id={'editForm'}
            validationGroup="FormEdicion">

            <GroupItem itemType="group" colCount={2} colSpan={2}>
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
                // isRequired={true}
                editorOptions={{
                  maxLength: 50,
                  inputAttr: { 'style': 'text-transform: uppercase' },
                  mode: "password",
                  showClearButton: true,
                }}
              >
                {/* <RequiredRule message={intl.formatMessage({ id: "SEGURIDAD.USUARIOS.CREAR_USUARIO.ISREQUIERD" })} /> */}
              </Item>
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

        </SimpleCard>
      </ContentBox>
    </>
  );
}

export default UsuarioEditPage;

