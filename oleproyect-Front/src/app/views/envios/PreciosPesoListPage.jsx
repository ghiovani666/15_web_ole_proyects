import React, { useEffect, useState } from "react";
import { useIntl, injectIntl } from "react-intl";
import { WithLoandingPanel } from "../../utils/withLoandingPanel";
import DataGrid, {
  Column,
  Pager,
  Paging,
  FilterRow,
  Button as ColumnButton,
  SearchPanel,
} from 'devextreme-react/data-grid';
import { Button as ButtonDev } from 'devextreme-react';

const PreciosPesoListPage = (props) => {

  const cellEstadoRender = e => {
    let estado = e.data.Activo;
    let css = "";
    switch (estado) {
      case "S":
        css = <i className={`mdi mdi-check-circle-outline clsFontSizeCheck`} ></i>;
        break;
      case "N":
        css = <i className={`mdi mdi-close-circle-outline clsFontSizeCheckRed`} ></i>;
        break;
      default: break;
    }
    return css;
  };

  return (
    <div className="container mt-3">
      <div className="clsProgramacionAlinearBotonCrear">
        <h3 className="clsProgramacionAlinearBotonCrear-relative">
          {props.titulo}
        </h3>
        {/* <ButtonDev
          icon="mdi mdi-plus"
          className="idRef65654 clsButtomOperation"
          type="default"
          onClick={props.nuevoRegistro}
          visible={props.accessButton.crear}
        /> */}

         <ButtonDev
            icon="mdi mdi-upload"
            className="clsButtomOperation"
            type="default"
            onClick={props.triggerFileInput}
            visible={props.accessButton.crear} // o puedes crear un permiso específico para importar
            text="Importar Excel"
          />
          <input
            type="file"
            ref={props.fileInputRef}
            onChange={props.handleImportExcel}
            accept=".xlsx, .xls, .csv"
            style={{ display: 'none' }}
          />

      </div>

      <DataGrid
        keyExpr="id_precio_peso"
        className="dx-card wide-card"
        dataSource={props.listarPrecios}
        showBorders={false}
        focusedRowEnabled={true}
        defaultFocusedRowIndex={0}
        columnAutoWidth={true}
        rowAlternationEnabled={true}
      >
        <Paging defaultPageSize={10} />
        <Pager showPageSizeSelector={true} showInfo={true} />
        <FilterRow visible={true} />
        <SearchPanel visible={true} highlightCaseSensitive={true} />

        <Column dataField="id_precio_peso" caption="ID" width={"10%"} alignment="center" />
         <Column
          dataField="nombre_producto"
          caption="Producto"
          width={"15%"}
        />
        <Column
          dataField="address_departamento"
          caption="Departamento"
        />
        <Column
          dataField="address_distrito"
          caption="Distrito"
        />
        <Column
          dataField="rango_min"
          caption="Peso Mínimo (kg)"
          dataType="number"
          format="#0.000"
          width={"10%"}
        />
        <Column
          dataField="rango_max"
          caption="Peso Máximo (kg)"
          dataType="number"
          format="#0.000"
          width={"10%"}
        />
        <Column
          dataField="precio"
          caption="Precio (S/)"
          dataType="number"
          format="#,##0.00"
          width={"10%"}
        />
        <Column
          dataField="pago_contra_entrega"
          caption="Pago Contra Entrega"
          width={"10%"}
          alignment="center"
          cellRender={({ data }) => <span>{data.pago_contra_entrega === '1' ? 'Sí' : 'No'}</span>}
        />
        <Column
          dataField="hora_regresiva"
          caption="Hora Regresiva"
          width={"10%"}
        />
        <Column
          dataField="hora_regresiva_descripcion"
          caption="Desc. Hora Regresiva"
          width={"15%"}
        />
        <Column
          dataField="paqueta_medidas"
          caption="Medidas Paquete"
          width={"10%"}
        />
        <Column
          dataField="paquete_dimencion"
          caption="Dimensión Paquete"
          width={"10%"}
          cellRender={({ data }) => {
            const dimension = data.paquete_dimencion;
            switch (dimension) {
              case '1': return "Pequeño";
              case '2': return "Mediano";
              case '3': return "Grande";
              default: return "Desconocido";
            }
          }}
        />

        <Column
          dataField="Activo"
          caption="Activo"
          width={"8%"}
          alignment="center"
          cellRender={cellEstadoRender}
        />
        {/* <Column type="buttons" fixedPosition="right" width={"10%"}>
          <ColumnButton
            icon="edit"
            hint="Editar"
            onClick={(e) => props.editarRegistro(e.row.data)}
            visible={props.accessButton.editar}
          />
          <ColumnButton
            icon="trash"
            hint="Eliminar"
            onClick={(e) => props.eliminarRegistro(e.row, false)}
            visible={props.accessButton.eliminar}
          />
        </Column> */}
      </DataGrid>


    </div>
  );
};

export default PreciosPesoListPage;
