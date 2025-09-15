import React, { useEffect, } from "react";
import { styled, } from "@mui/material/styles";
import { useIntl, injectIntl } from "react-intl";
import DataGrid, {
  Column,
  Pager,
  Paging,
  FilterRow,
  Button as ColumnButton,
  SearchPanel,
  // Editing, Summary, TotalItem
} from 'devextreme-react/data-grid';
import { Button as ButtonDev } from 'devextreme-react';
import { WithLoandingPanel } from "../../utils/withLoandingPanel";
// STYLED COMPONENTS
const ContentBox = styled("div")(({ theme }) => ({
  margin: "2rem",
  [theme.breakpoints.down("sm")]: { margin: "1rem" }
}));

const RolesListPage = props => {
  const { accessButton, setLoading } = props;

  const intl = useIntl();

  const editarRegistro = evt => {
    props.editarRegistro(evt.row.data);
  };

  const eliminarRegistro = evt => {
    props.eliminarRegistro(evt.row.data, false);
  };
  const asignarPemisos = evt => {
    props.asignarPemisos(evt.row.data);
  };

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
  useEffect(() => {
    setLoading(false);
  }, []);

  return (
    <>
      <ContentBox className="analytics">

        <div className="clsProgramacionAlinearBotonCrear" >
          <h3 className="clsProgramacionAlinearBotonCrear-relative">
            {props.titulo}
          </h3>
          <ButtonDev
            icon="mdi mdi-plus" className="idRef65654 clsButtomOperation"
            type="default"
            onClick={props.nuevoRegistro}
            visible={accessButton.crear ? true : false}
          />
        </div>

        <DataGrid
          keyExpr="id_roles"
          className={'dx-card wide-card'}
          dataSource={props.listarUsuario}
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
            visible={true}
            highlightCaseSensitive={true}
          />

          <Column
            dataField={'id_roles'}
            caption={'Código'}
            width={100}
            alignment={"center"}
          />

          <Column
            dataField={'nombre'}
            caption={'Nombre'}
          />

          <Column
            dataField={'created_at'}
            caption={'Fecha Creación'}
            dataType="date" format="dd/MM/yyyy" alignment={"center"}
          />

          <Column
            dataField={'Activo'}
            caption={'Activo'}
            width={"10%"}
            // calculateCellValue={obtenerCampoActivo}
            cellRender={cellEstadoRender}
          />
          <Column
            type="buttons"
            caption={'Asig. Menú'}
            visible={accessButton.agregar_permiso ? true : false}
          >
            <ColumnButton
              icon="bulletlist"
              hint={"Asignar Permisos"}
              onClick={asignarPemisos}
            />
          </Column>

          <Column
            type="buttons"
            visible={true}
          // fixed={true}
          // fixedPosition="right"
          >
            <ColumnButton
              icon="edit"
              hint={"Editar"}
              onClick={editarRegistro}
              visible={accessButton.editar ? true : false}
            />
            <ColumnButton
              icon="trash"
              hint={"Eliminar"}
              onClick={eliminarRegistro}
              visible={accessButton.eliminar ? true : false}
            />
          </Column>

        </DataGrid>
      </ContentBox>
    </>
  );
}

export default injectIntl(WithLoandingPanel(RolesListPage));