import React from "react";
import { styled, } from "@mui/material/styles";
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

// STYLED COMPONENTS
const ContentBox = styled("div")(({ theme }) => ({
  margin: "2rem",
  [theme.breakpoints.down("sm")]: { margin: "1rem" }
}));

const UsuarioListPage = props => {
  const { accessButton } = props;
  const editarRegistro = evt => {
    props.editarRegistro(evt.row.data);
  };

  const openModalPerfil = evt => {
    props.seleccionarPerfil(evt.row.data);
  };

  const eliminarRegistro = evt => {
    props.eliminarRegistro(evt.row.data, false);
  };

  const contextMenuHandler = (e) => {
    if (e.row.rowType === "data") {
      e.items = [{
        icon: "edit",
        text: "Editar",
        onItemClick: function () {
          // e.component.editRow(e.row.rowIndex);
          props.editarRegistro();
        }
      },
      {
        icon: "trash",
        text: "Eliminar",
        onItemClick: function () {
          e.component.addRow();
        }
      },
      ];
    }
  }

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
          keyExpr="id"
          className={'dx-card wide-card'}
          dataSource={props.listarUsuario}
          showBorders={false}
          focusedRowEnabled={true}
          defaultFocusedRowIndex={0}
          columnAutoWidth={true}
          // columnHidingEnabled={true}
          rowAlternationEnabled={true}
          onContextMenuPreparing={contextMenuHandler}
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
            dataField={'id'}
            caption={'IdUsuario'}
            width={100}
            alignment={"center"}
          />

          <Column
            dataField={'name'}
            caption={'Nombre'}
          />
          <Column
            dataField={'email'}
            caption={'Email'}
          />

          <Column
            dataField={'created_at'}
            caption={'Fecha Creación'}
            dataType="date" format="dd/MM/yyyy" alignment={"center"}
          />

          <Column
            dataField={'status'}
            caption={'Estado'}
            width={"10%"}
            // calculateCellValue={obtenerCampoActivo}
            cellRender={cellEstadoRender}
          />

          {/* <Editing
            mode="row"
            useIcons={true}
            allowUpdating={true}
          /> */}
          <Column
            type="buttons"
            caption={'Asig. Perfil'}
            visible={accessButton.agregar_perfil ? true : false}
          >
            <ColumnButton
              icon="bulletlist"
              hint={"Asignar Permisos"}
              onClick={openModalPerfil}
            // visible={accessButton.agregar_permiso ? true : false}
            />
          </Column>
          <Column type="buttons" visible={true}>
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
export default UsuarioListPage;