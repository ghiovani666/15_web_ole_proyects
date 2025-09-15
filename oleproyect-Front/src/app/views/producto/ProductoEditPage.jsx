import React, { useEffect, useState, useRef, useImperativeHandle } from "react";
import { useIntl } from "react-intl";
import Form, {
  Item,
  GroupItem,
} from "devextreme-react/form";
import { Box, Typography, TextField, Rating, } from '@mui/material';

import { styled } from '@mui/material/styles';
import { PortletHeader, PortletHeaderToolbar, } from "../../partials/content/Portlet";
import { Button as ButtonDev } from "devextreme-react";
import { SimpleCard, } from "app/components";
import { Avatar } from "@files-ui/react";
import Badge from "@mui/material/Badge";
import PhotoCameraIcon from "@mui/icons-material/PhotoCamera";
import { toasts, } from "../../components/notify-messages";
import { authJWTConfig } from "../../config";
export const DomainBackend = authJWTConfig.domain + "/";
import ProductoFotoEditPage from "./ProductoFotoEditPage";
import { listarDimencionPaquete, } from "../../utils/utils";
import PesoInput from "../../components/PesoInput";


const OldPriceTextField = styled(TextField)({
  '& .MuiInputBase-input': {
    textDecoration: 'line-through',
    color: 'text.secondary',
  },
});
const PesoBrutoTextField = styled(TextField)({
  '& .MuiInputBase-input': {
    // textDecoration: 'line-through',
    color: 'text.secondary',
  },
});

const PrecioYapeTextField = styled(TextField)({
  '& .MuiInputBase-input': {
    // textDecoration: 'line-through',
    color: 'text.secondary',
  },
});

const ProductoEditPage = props => {

  const { accessButton } = props;
  const intl = useIntl();

  const [imagenProfile, setImagenProfile] = useState(null);

  const [ratingValueValid, setRatingValueValid] = useState(false);

  const [ratingValue, setRatingValue] = useState(
    props.dataRowEditNew?.numero_estrellas
      ? Number(props.dataRowEditNew.numero_estrellas)
      : 3.5
  );

  const oldPriceRef = useRef(null);
  const pesoBrutoRef = useRef(null);
  const precioYapeRef = useRef(null);

  const timePromocionRef = useRef(null);
  const [timePromocion, setTimePromocion] = useState('15:30');
  // 1. Crea la referencia
  const [dimencionPaquete, setDimencionPaquete] = useState([]);
  const [pesoKilogramo, setPesoKilogramo] = useState(null);


  const handleRatingChange = (event, newValue) => {
    setRatingValue(newValue);
    setRatingValueValid(true);
  };

  const handleTimeChange = (event) => {
    setTimePromocion(event.target.value);
  };

  async function cargarCombos() {
    setDimencionPaquete(listarDimencionPaquete());

  }

  function grabar(e) {

    let result = e.validationGroup.validate();
    if (result.isValid) {

      // Obtener el valor numérico
      props.dataRowEditNew.peso_kilogramo = pesoBrutoRef.current.getValue();
      // O también puedes obtener el string formateado si lo necesitas:
      // const pesoFormateado = pesoBrutoRef.current.getRawValue();

      props.dataRowEditNew.precio_old = oldPriceRef.current.value;
      props.dataRowEditNew.peso_kilogramo = pesoBrutoRef.current.getRawValue();
      props.dataRowEditNew.numero_estrellas = ratingValue;
      props.dataRowEditNew.corte_tiempo_promocion = timePromocionRef.current.value;
      props.dataRowEditNew.precio_yape = precioYapeRef.current.value;

      if (props.dataRowEditNew.esNuevoRegistro && imagenProfile !== null) {
        props.agregarProducto(props.dataRowEditNew);
      } else {
        props.actualizarProducto(props.dataRowEditNew);
      }
    } else {
      toasts('info', intl.formatMessage({ id: "COMMON.MESSAGES.VALIDACION.CAMPOS.IMGEN" }))
    }
  }

  const handleChangeSource = (selectedFile) => {
    props.dataRowEditNew.pro_imagen = selectedFile
    setImagenProfile(selectedFile)
  };

  // Sincroniza ratingValue cada vez que cambie el dato de edición
  useEffect(() => {
    setRatingValue(
      props.dataRowEditNew?.numero_estrellas
        ? Number(props.dataRowEditNew.numero_estrellas)
        : 3.5
    );
  }, [props.dataRowEditNew?.numero_estrellas]);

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

            <GroupItem itemType="group" colCount={2}>
              <GroupItem colSpan={1} cssClass="idRef54545 text-center" >
                <Item>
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
                    <Avatar
                      src={imagenProfile ? imagenProfile : props.dataRowEditNew?.url_imagen ? DomainBackend + props.dataRowEditNew?.url_imagen : `/assets/logos/subir_imagen.png`}
                      alt="Avatar" onChange={handleChangeSource}

                    />
                  </Badge>
                </Item>
              </GroupItem>

              <GroupItem colSpan={1}>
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
                  // isRequired={true}
                  colSpan={2}
                  editorType="dxTextArea"
                  editorOptions={{
                    maxLength: 500,
                    showClearButton: true,
                    // inputAttr: { style: "text-transform: uppercase" },
                    width: "100%",
                    height: 120,
                    // readOnly: modeView ? true : false
                  }}
                />
              </GroupItem>

            </GroupItem>

            <GroupItem itemType="group" colCount={2}>

              <GroupItem colSpan={2} colCount={2}>

                <Item>
                  <div style={{ display: 'flex', gap: '1rem' }}>
                    <Box>
                      <Typography variant="subtitle1" gutterBottom>
                        Valoración del producto
                      </Typography>
                      <Rating
                        name="product-rating"
                        value={ratingValueValid ? ratingValue : props.dataRowEditNew.numero_estrellas ?? ratingValue}
                        onChange={handleRatingChange}
                        precision={0.5}
                        size="large"

                      />
                      <Typography variant="caption" display="block" sx={{ mt: 1 }}>
                        {ratingValue} estrellas
                      </Typography>
                    </Box>
                    <Box>
                      <Typography variant="subtitle1" gutterBottom>
                        Precio Yape <img src="../assets/images/logo-yape.jpg" alt="Yape" style={{ width: 'auto', height: '28px', verticalAlign: 'middle' }} />
                      </Typography>
                      <PrecioYapeTextField
                        variant="outlined"
                        defaultValue={props.dataRowEditNew.precio_yape ?? ""}
                        inputRef={precioYapeRef} // Asignamos la referencia
                        InputProps={{
                          startAdornment: (
                            <Typography variant="body1" sx={{ mr: 1 }}>
                              S/
                            </Typography>
                          ),
                        }}
                      />
                    </Box>
                  </div>
                </Item>
                <Item>

                  <div style={{ display: 'flex', gap: '1rem' }}>
                    {/* Precio Antiguo */}
                    <Box>
                      <Typography variant="subtitle1" gutterBottom>
                        Precio anterior
                      </Typography>
                      <OldPriceTextField
                        variant="outlined"
                        defaultValue={props.dataRowEditNew.precio_old ?? ""}
                        inputRef={oldPriceRef} // Asignamos la referencia
                        InputProps={{
                          startAdornment: (
                            <Typography variant="body1" sx={{ mr: 1 }}>
                              S/
                            </Typography>
                          ),
                        }}
                      />
                    </Box>
                    {/*Peso bruto */}
                    <Box>
                      <Typography variant="subtitle1" gutterBottom>
                        Peso bruto (g)
                      </Typography>
                      <PesoInput
                        ref={pesoBrutoRef}
                        value={props.dataRowEditNew.peso_kilogramo}
                      />
                    </Box>

                    <Box>
                      <Typography variant="subtitle1" gutterBottom>
                        Hora
                      </Typography>
                      <TextField
                        type="time"
                        inputRef={timePromocionRef}
                        defaultValue={props.dataRowEditNew.corte_tiempo_promocion ?? ""}
                      />
                    </Box>
                  </div>

                </Item>
                <Item
                  dataField="precio"
                  isRequired={true}
                  label={{ text: intl.formatMessage({ id: "ADMINISTRACION.PRODUCTO.FORM.PRECIO" }) }}
                />
                <Item
                  dataField="stock"
                  isRequired={true}
                  label={{ text: intl.formatMessage({ id: "ADMINISTRACION.PRODUCTO.FORM.STOCK" }) }}
                  editorOptions={{
                    inputAttr: { style: "text-transform: uppercase" },
                  }}
                />
                <Item
                  dataField="id_producto_categoria"
                  isRequired={true}
                  editorType="dxSelectBox"
                  label={{ text: intl.formatMessage({ id: "ADMINISTRACION.PRODUCTO.FORM.CATEGORIA" }) }}
                  editorOptions={{
                    items: props.listaCategoria,
                    valueExpr: "id_producto_categoria",
                    displayExpr: "nombre",
                    showClearButton: true,
                    onValueChanged: e => props.obtenerListaSubCategoria({ id_producto_categoria: e.value })

                  }}
                />
                <Item
                  dataField="id_producto_categoria_sub"
                  // isRequired={true}
                  editorType="dxSelectBox"
                  label={{ text: intl.formatMessage({ id: "ADMINISTRACION.PRODUCTO.FORM.CATEGORIA.SUB" }) }}
                  editorOptions={{
                    items: props.listaCategoriaSub,
                    valueExpr: "id_producto_categoria_sub",
                    displayExpr: "nombre",
                    showClearButton: true,
                    //  onValueChanged: e =>props.obtenerListaSubCategoria({id_producto_categoria: e.value})
                  }}
                />

                <Item
                  dataField="paqueta_medidas"
                  editorType="dxSelectBox"
                  label={{ text: "Medida del paquete" }}
                  editorOptions={{
                    items: props.listDimensionProducto,
                    valueExpr: "paqueta_medidas",
                    displayExpr: "paqueta_medidas",
                    showClearButton: true,
                  }}
                />

                <Item
                  dataField="paquete_dimencion"
                  label={{ text: "Dimensión del paquete" }}
                  editorType="dxSelectBox"
                  editorOptions={{
                    laceholder: "Ej: Grande, Mediano, Pequeño",
                    items: dimencionPaquete,
                    valueExpr: "Valor",
                    showClearButton: true,
                    displayExpr: "Descripcion"
                  }}
                />

                <Item
                  dataField="id_producto_tipo"
                  // isRequired={true}
                  editorType="dxSelectBox"
                  label={{ text: intl.formatMessage({ id: "COMMON.ACTION.ESTIQUETA" }) }}
                  editorOptions={{
                    items: props.listaTipo,
                    valueExpr: "id_producto_tipo",
                    displayExpr: "nombre",
                    showClearButton: true,
                  }}
                />

                <Item
                  dataField="Activo"
                  label={{ text: intl.formatMessage({ id: "COMMON.ACTION.ESTADO" }) }}
                  editorType="dxSelectBox"
                  editorOptions={{
                    items: props.estadoSimple,
                    valueExpr: "Valor",
                    displayExpr: "Descripcion",
                  }}
                />
              </GroupItem>

            </GroupItem>

            {
              !props.dataRowEditNew.esNuevoRegistro && (
                <GroupItem itemType="group" colCount={1}>
                  <ProductoFotoEditPage
                    listarFotos={props.listarFotos}
                    agregarFotoProducto={(event) => props.agregarFotoProducto(event)}
                    eliminarRegistroFotos={(event) => props.eliminarRegistroFotos(event)}
                    actualizarOrdenFoto={(event) => props.actualizarOrdenFoto(event)}

                  />
                </GroupItem>
              )
            }

          </Form>



        </SimpleCard>
      </div >
    </>
  );
}

export default ProductoEditPage;

