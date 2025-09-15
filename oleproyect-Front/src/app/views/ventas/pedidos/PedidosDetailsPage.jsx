import React, { useEffect, useState, useCallback, useRef } from "react";
import { Switch, FormControlLabel, Typography, Box, Divider, } from '@mui/material';
import { useIntl } from "react-intl";
import { PortletHeader, PortletHeaderToolbar, } from "../../../partials/content/Portlet";
import { Button as ButtonDev } from "devextreme-react";
import { EstadoDeEntrega, } from "../../../utils/utils";
import { SimpleCard, } from "app/components";
import { SelectBox } from 'devextreme-react/select-box';
import AppConstants from "../../../../../Constant";

import DataGrid, {
  Column,
  Pager,
  Paging,
  FilterRow,
  SearchPanel,
} from 'devextreme-react/data-grid';
import { Paragraph } from "app/components/Typography";
import Grid from '@mui/material/Grid';
import FileViewer from "./FileViewer";
const PedidosDetailsPage = props => {
  const { accessButton, dataRowEditNew } = props;
  // console.log('%c [test]-201', 'font-size:13px; background:pink; color:#bf2c9f;', import.meta.env.VITE_AUTHJWT_DOMAIN)

  const intl = useIntl();
  const [estadoDelProducto, setEstadoDelProducto] = useState([]);
  const [idEstadoProducto, setIdEstadoProducto] = useState(null);
  const [devuelto, setDevuelto] = useState(false);
  const [isComprobante, setIsComprobante] = useState(false);
 
console.log('%c [test]-31', 'font-size:13px; background:pink; color:#bf2c9f;', dataRowEditNew.listarDetalle)

  const isCheck = Object.keys(dataRowEditNew).length === 0 ? false :
    dataRowEditNew.listarDetalle[0]?.devolucion != null ?
      dataRowEditNew.listarDetalle[0]?.devolucion
      : false

  const isCheckComprobante = Object.keys(dataRowEditNew).length === 0 ? false :
    dataRowEditNew.listarDetalle[0]?.comprobante_conforme != null ?
      dataRowEditNew.listarDetalle[0]?.comprobante_conforme
      : false

  // Manejador del cambio de estado
  const handleChangeDevuelto = (event) => {
    const nuevoEstado = event.target.checked;
    setDevuelto(nuevoEstado);
    const params = {
      id_pedido: props.dataRowEditNew?.listarDetalle[0].id_pedido,
      devolucion: nuevoEstado,
    }
    props.actualizarEstadoDevuelto(params);
  };

  // Manejador del cambio de estado
  const handleChangeComprobante = (event) => {
    const nuevoEstado_ = event.target.checked;
    setIsComprobante(nuevoEstado_);
    const params = {
      id_pedido: props.dataRowEditNew?.listarDetalle[0].id_pedido,
      comprobante_conforme: nuevoEstado_,
    }
    props.actualizarComprobanteConforme(params);
  };


  async function cargarCombos() {
    let estadoProducto = EstadoDeEntrega();
    setEstadoDelProducto(estadoProducto);
  }
  function grabar(e) {
    const params = {
      id_pedido: props.dataRowEditNew?.listarDetalle[0].id_pedido,
      estado: idEstadoProducto,
    }
    props.actualizarEstaPedido(params);
  }

  const changeEstadoPedido = useCallback((e) => {
    setIdEstadoProducto(e.value);
  }, []);

  useEffect(() => {
    cargarCombos();

    if (isCheck === 1) {
      setDevuelto(true);
    } else {
      setDevuelto(false);
    }

    if (isCheckComprobante === 1) {
      setIsComprobante(true);
    } else {
      setIsComprobante(false);
    }

  }, [isCheck, isCheckComprobante]);

  return (
    <>
      <div className="container mt-4 ">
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

          <Grid container spacing={3} xs={12}>

            <Grid container item xs={4}>

              <Grid item sm={12} xs={6} className="clsCabeceraGuiaRemision_" >
                <div className="img-wrapper">
                  <img src={AppConstants.UrlLogos} width="50%" alt="" />
                </div>
                <Paragraph sx={{ fontWeight: 'bold' }}>Cliente</Paragraph>
                <Paragraph className="mb-3">
                  {Object.keys(dataRowEditNew).length === 0 ? null : dataRowEditNew.listarDetalle[0]?.cliente_nombre}
                </Paragraph>
                <Paragraph sx={{ fontWeight: 'bold' }}>Dirección de envío</Paragraph>
                <Paragraph>
                  {Object.keys(dataRowEditNew).length === 0 ? null : dataRowEditNew.listarDetalle[0]?.direccion_envio_ubicacion}
                </Paragraph>
                {/* <Paragraph>LURIGANCHO - LIMA-LIMA </Paragraph> */}

                {/* Agrega esta parte para mostrar el comprobante */}
                {Object.keys(dataRowEditNew).length === 0 ? null : (
                  <Box mt={2}>
                    <Typography variant="subtitle2">Comprobante:</Typography>
                    <FileViewer
                      fileUrl={`${import.meta.env.VITE_AUTHJWT_DOMAIN}/api/storage/${dataRowEditNew.listarDetalle[0]?.subido_comprobante_url}`}
                      fileName={dataRowEditNew.listarDetalle[0]?.subido_comprobante_url}
                    />
                  </Box>
                )}

              </Grid>

            </Grid>

            <Grid container item xs={4}>

              <Grid item sm={12} xs={6} className="clsCabeceraGuiaRemision_" >
                <Paragraph sx={{ fontWeight: 'bold' }}>Código referencia</Paragraph>
                <Paragraph className="mb-3">  {Object.keys(dataRowEditNew).length === 0 ? null : dataRowEditNew.listarDetalle[0]?.codigo_pedido}</Paragraph>

                <Paragraph sx={{ fontWeight: 'bold' }}>Fecha</Paragraph>
                <Paragraph className="mb-3">
                  {Object.keys(dataRowEditNew).length === 0 ? null : dataRowEditNew.listarDetalle[0]?.created_at}
                </Paragraph>

                <SelectBox
                  // value={idMedidaSeleccionado}
                  // onValueChanged={changeIdMedida}
                  value={idEstadoProducto !== null ? idEstadoProducto : Object.keys(dataRowEditNew).length === 0 ? null : dataRowEditNew.listarDetalle[0]?.estado}
                  onValueChanged={changeEstadoPedido}
                  valueExpr="Valor"
                  // searchEnabled={true}
                  displayExpr="Descripcion"
                  label="Estado de entrega"
                  dataSource={estadoDelProducto}
                  placeholder="Seleccione ..."
                  stylingMode={'outlined'}
                  labelMode={'floating'}
                  height={40}
                />
                <Paragraph sx={{ fontWeight: 'bold' }} className="mt-3">¿Producto devuelto?</Paragraph>

                <FormControlLabel
                  control={
                    <Switch
                      checked={devuelto}
                      onChange={handleChangeDevuelto}
                      color="primary"
                      inputProps={{ 'aria-label': 'control-switch-devuelto' }}
                    />
                  }
                  label={devuelto ? "Devuelto (Sí)" : "Devuelto (No)"}
                />

              </Grid>

            </Grid>

            <Grid container xs={4} >
              <Grid item xs={3} sm={3}></Grid>
              <Grid item xs={9} sm={9}>
                <Box
                  sx={{
                    border: '2px solid #1976d2', // Borde de 2px de color azul
                    padding: '16px',              // Relleno dentro de la caja
                    borderRadius: '8px',          // Bordes redondeados
                    maxWidth: '300px',            // Ancho máximo
                    margin: '20px auto',           // Centrar la caja en la pantalla
                    textAlign: 'center',         // Centrar el texto
                  }}
                >
                  <Paragraph>RUC/DNI:

                    {Object.keys(dataRowEditNew).length === 0 ? null :
                      dataRowEditNew.listarDetalle[0]?.direccion_envio_ruc === null ? dataRowEditNew.listarDetalle[0]?.direccion_envio_dni : dataRowEditNew.listarDetalle[0]?.direccion_envio_ruc
                    }

                  </Paragraph>
                  <Paragraph sx={{ fontWeight: 'bold' }}>RECIBO</Paragraph>
                  <Typography variant="body1">
                    Nro:{Object.keys(dataRowEditNew).length === 0 ? null : dataRowEditNew.listarDetalle[0]?.codigo_boleta_o_factura}
                  </Typography>

                </Box>

                <Paragraph sx={{ fontWeight: 'bold' }} className="mt-3">¿Comprobante aprobado?</Paragraph>

                <FormControlLabel
                  control={
                    <Switch
                      checked={isComprobante}
                      onChange={handleChangeComprobante}
                      color="primary"
                      inputProps={{ 'aria-label': 'control-switch-devuelto' }}
                    />
                  }
                  label={isComprobante ? "Conforme (Sí)" : "Conforme (No)"}
                />
              </Grid>
            </Grid>
          </Grid>

          <DataGrid
            keyExpr="RowIndex"
            className={'dx-card wide-card'}
            dataSource={dataRowEditNew.listarDetalle}
            showBorders={false}
            focusedRowEnabled={true}
            defaultFocusedRowIndex={0}
            columnAutoWidth={true}
            // columnHidingEnabled={true}
            rowAlternationEnabled={true}
          // onEditingStart={editarRegistro}

          >
            <Paging defaultPageSize={10} />
            <Pager showPageSizeSelector={true} showInfo={true} />
            <FilterRow visible={false} />
            <SearchPanel
              visible={false}
              highlightCaseSensitive={true}
            />

            <Column
              dataField={'pro_nombre'}
              caption={'Nombre'}
              width={"70%"}

            />
            <Column
              dataField={'pro_precio'}
              caption={'Precio Unitario'}
              width={"10%"}


            />
            <Column
              dataField={'pro_cantidad'}
              caption={'Cantidad'}
              width={"10%"}

            />
            <Column
              dataField={'pro_total'}
              caption={'Total S/'}
              width={"10%"}
              alignment={"center"}
            />

          </DataGrid>

          {/* Invoice Summary */}
          <Grid container justifyContent="flex-end">
            <Grid item xs={12} sm={6} md={4}>
              <Box p={2}>
                <Grid container spacing={2}>

                  <Grid item xs={6}>
                    <Typography variant="body1">Subtotal:</Typography>
                  </Grid>
                  <Grid item xs={6}>
                    <Typography variant="body1" align="right">
                      S/ {Object.keys(dataRowEditNew).length === 0 ? '0.00' : Number((dataRowEditNew.listarDetalle[0]?.pro_total).toFixed(2))}
                    </Typography>
                  </Grid>

                  <Grid item xs={6}>
                    <Typography variant="body1">Descuento:</Typography>
                  </Grid>
                  <Grid item xs={6}>
                    <Typography variant="body1" align="right">
                      S/ {Object.keys(dataRowEditNew).length === 0 ? '0.00' : dataRowEditNew.listarDetalle[0]?.pro_descuento}
                    </Typography>
                  </Grid>

                  <Grid item xs={6}>
                    <Typography variant="body1">Cupón de descuento:</Typography>
                  </Grid>
                  <Grid item xs={6}>
                    <Typography variant="body1" align="right">
                      S/ {Object.keys(dataRowEditNew).length === 0 ? '0.00' : dataRowEditNew.listarDetalle[0]?.pro_descuento_cupon}
                    </Typography>
                  </Grid>

                  <Grid item xs={6}>
                    <Typography variant="body1">Impuesto IGV %:</Typography>
                  </Grid>
                  <Grid item xs={6}>
                    <Typography variant="body1" align="right">
                      S/ {Object.keys(dataRowEditNew).length === 0 ? '0.00' : dataRowEditNew.listarDetalle[0]?.pro_igv}
                    </Typography>
                  </Grid>
                  <Grid item xs={6}>
                    <Typography variant="body1">Costo de envío:</Typography>
                  </Grid>
                  <Grid item xs={6}>
                    <Typography variant="body1" align="right">
                      S/ {Object.keys(dataRowEditNew).length === 0 ? '0.00' : dataRowEditNew.listarDetalle[0]?.pro_costo_envio}
                    </Typography>
                  </Grid>


                  <Grid item xs={12}>
                    <Divider />
                  </Grid>
                  <Grid item xs={6}>
                    <Typography variant="h6">Total:</Typography>
                  </Grid>
                  <Grid item xs={6}>
                    <Typography variant="h6" align="right">
                      S/ {Object.keys(dataRowEditNew).length === 0 ? '0.00' : Number((dataRowEditNew.listarDetalle[0]?.pro_total).toFixed(2))}
                    </Typography>
                  </Grid>
                </Grid>
              </Box>
            </Grid>
          </Grid>
        </SimpleCard>
      </div>
    </>
  );
}

export default PedidosDetailsPage;

