import React, { useEffect, useState, } from "react";
import { useIntl } from "react-intl";
import { styled, } from "@mui/material/styles";
import Form, {
  Item,
  GroupItem,
} from "devextreme-react/form";
import { PortletHeader, PortletHeaderToolbar, } from "../../../partials/content/Portlet";
import { Button as ButtonDev } from "devextreme-react";
import { listarEstadoSimple, EstadoDelProducto, } from "../../../utils/utils";
import { SimpleCard, } from "app/components";
import { listar } from "../../../api/producto_categoria.api";
import { Avatar } from "@files-ui/react";
import Badge from "@mui/material/Badge";
import PhotoCameraIcon from "@mui/icons-material/PhotoCamera";

// STYLED COMPONENTS
const ContentBox = styled("div")(({ theme }) => ({
  margin: "2rem",
  [theme.breakpoints.down("sm")]: { margin: "1rem" }
}));

const PedidosEditPage = props => {
  const { accessButton } = props;
  const intl = useIntl();
  const [estadoSimple, setEstadoSimple] = useState([]);
  const [estadosDelProducto, setEstadosDelProducto] = useState([]);
  const [imagenProfile, setImagenProfile] = useState(null);

  async function cargarCombos() {
    let estadoSimple = listarEstadoSimple();
    // let estadoDelProducto = EstadoDelProducto();
    let listarProductoCategoria = await listar();
 
    setEstadoSimple(estadoSimple);
    setEstadosDelProducto(listarProductoCategoria);
  }

  const Container = styled("div")(({ theme }) => ({
    margin: 30,
    [theme.breakpoints.down("sm")]: { margin: 16 },
    "& .breadcrumb": { marginBottom: 30, [theme.breakpoints.down("sm")]: { marginBottom: 16 } }
  }));


  function grabar(e) {

    let result = e.validationGroup.validate();
    if (result.isValid) {
      if (props.dataRowEditNew.esNuevoRegistro) {
        props.agregarProducto(props.dataRowEditNew);
      } else {
        props.actualizarProducto(props.dataRowEditNew);
      }
    }
  }
  const handleChangeSource = (selectedFile) => {
    setImagenProfile(selectedFile)
  };

  useEffect(() => {
    cargarCombos();
  }, []);

  return (
    <>
           <div className="container mt-4">
        <PortletHeader
          title={props.titulo}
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

              {/* <Item>
                <Badge
                  overlap="circular"
                  anchorOrigin={{ vertical: "bottom", horizontal: "right" }}
                  badgeContent={
                    <PhotoCameraIcon
                      sx={{
                        border: "5px solid white",
                        backgroundColor: "#ff558f",
                        borderRadius: "50%",
                        padding: ".2rem",
                        width: 35,
                        height: 35
                      }}
                    ></PhotoCameraIcon>
                  }
                >
                  <Avatar src={imagenProfile ? imagenProfile : props.dataRowEditNew.url_imagen ? URL + props.dataRowEditNew.url_imagen : `/assets/logos/subir_imagen.png`} alt="Avatar" onChange={handleChangeSource} />
                </Badge>
              </Item> */}

              <Item
                dataField="nombre"
                label={{ text: intl.formatMessage({ id: "ADMINISTRACION.PRODUCTO.FORM.NOMBRE" }) }}
                isRequired={true}
                editorOptions={{
                  // inputAttr: { style: "text-transform: uppercase" },
                }}
              />

              <Item
                dataField="descripcion"
                label={{ text: intl.formatMessage({ id: "ADMINISTRACION.PRODUCTO.FORM.DESCRIPCION" }), }}
                isRequired={true}
                colSpan={2}
                editorType="dxTextArea"
                editorOptions={{
                  maxLength: 500,
                  // inputAttr: { style: "text-transform: uppercase" },
                  width: "100%",
                  height: 120,
                  // readOnly: modeView ? true : false
                }}
              />


              <Item
                dataField="precio"
                label={{ text: intl.formatMessage({ id: "ADMINISTRACION.PRODUCTO.FORM.PRECIO" }) }}
              />
              <Item
                dataField="stock"
                label={{ text: intl.formatMessage({ id: "ADMINISTRACION.PRODUCTO.FORM.STOCK" }) }}
                editorOptions={{
                  inputAttr: { style: "text-transform: uppercase" },
                }}
              />

              <Item
                dataField="id_producto_categoria"
                editorType="dxSelectBox"
                label={{ text: intl.formatMessage({ id: "ADMINISTRACION.PRODUCTO.FORM.CATEGORIA" }) }}
                editorOptions={{
                  items: estadosDelProducto,
                  valueExpr: "id_producto_categoria",
                  displayExpr: "nombre",
                  showClearButton: true,
                }}
              />

              <Item
                dataField="Activo"
                label={{ text: intl.formatMessage({ id: "ADMINISTRACION.PRODUCTO.FORM.ACTIVO" }) }}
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

      </div>
    </>
  );
}

export default PedidosEditPage;

