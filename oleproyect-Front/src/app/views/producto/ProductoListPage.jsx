import React, { useEffect, useState, useCallback, } from "react";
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
import { authJWTConfig } from "../../config";
export const DomainBackend = authJWTConfig.domain + "/";
import Link from '@mui/material/Link';
import Chip from '@mui/material/Chip';
import FilterListIcon from '@mui/icons-material/FilterList';

const FILTRO_KEY = "chip_filter_selected";

const ProductoListPage = props => {
  const { accessButton } = props;
  // Intenta leer el filtro seleccionado de localStorage (solo una vez, después del borrado)
  const [filtarProEnable, setFiltarProEnable] = useState(() => {
    const saved = localStorage.getItem(FILTRO_KEY);
    return saved !== null ? Number(saved) : 0;
  });

  const editarRegistro = evt => {
    props.editarRegistro(evt.row.data);
  };

  const editarRegistroImgList = evt => {
    props.editarRegistroImgList(evt.row.data);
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


  const cellRenderImagen = e => {
    let imagen_ = e.data.url_imagen;
    const imgenURL = DomainBackend + imagen_; // URL de la  Imagen

    let css = <>
      <Link href="javascript:void(0);" onClick={() => props.funOpenModalProductoImagen({ url_imagen: imgenURL })} >
        <img className="devsite-landing-row-item-icon" height="64" loading="lazy" width="64" src={imgenURL} style={{ objectFit: "contain" }} ></img>
      </Link>
    </>;
    return css;
  };

  // Cambia filtro y guarda en localStorage
  const filtrarProductos = (isEtiqueta) => {
    setFiltarProEnable(isEtiqueta);
    localStorage.setItem(FILTRO_KEY, isEtiqueta);
    props.setListarProductoFiltro(isEtiqueta);
  };

  // Al refrescar la página, borra el filtro de localStorage (solo la primera vez)
  useEffect(() => {
    filtrarProductos(0); // Resetea el filtro a "Todos" al cargar la página
  }, []);


  return (
    <>
      <div className="container mt-4">

        <div className="clsProgramacionAlinearBotonCrear" >
          <h3 className="clsProgramacionAlinearBotonCrear-relative">
            {props.titulo}
          </h3>
          <div>
            <Chip
              label="Más Vendidos"
              variant={filtarProEnable === 1 ? "filled" : "outlined"}
              component="a"
              hint={"Más Vendidos"}
              href="#basic-chip"
              className="me-2"
              icon={<FilterListIcon />}
              onClick={() => filtrarProductos(1)} // 1 = Mas Vendidos
              clickable

            />
            <Chip
              label="Nuestro Productos"
              variant={filtarProEnable === 2 ? "filled" : "outlined"}
              component="a"
              href="#basic-chip"
              className="me-2"
              icon={<FilterListIcon />}
              onClick={() => filtrarProductos(2)} // 2 = Nuestros Productos
              clickable

            />
            <Chip

              label="Todos"
              variant={filtarProEnable === 0 ? "filled" : "outlined"}
              className="me-2"
              icon={<FilterListIcon />}
              onClick={() => filtrarProductos(0)} // 0 = Todos Productos
              clickable
            />
            <ButtonDev
              icon="mdi mdi-plus" className="idRef65654 clsButtomOperation"
              type="default"
              onClick={props.nuevoRegistro}
              visible={accessButton.crear ? true : false}
            />
          </div>

        </div>

        <DataGrid
          keyExpr="RowIndex"
          className={'dx-card wide-card'}
          dataSource={props.listarProductos}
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
            dataField={'id_producto'}
            caption={'Código'}
            width={100}
            alignment={"center"}
          />
          <Column
            dataField={'url_imagen'}
            caption={'Imagen'}
            cellRender={cellRenderImagen}
          />

          <Column
            dataField={'nombre'}
            caption={'Nombre'}
            width={200}

          />
          <Column
            dataField={'codigo_producto'}
            caption={'Código'}
          />
          <Column
            dataField={'descripcion'}
            caption={'Descripcion'}
            width={150}

          />
          <Column
            dataField={'precio'}
            caption={'precio'}
          />
          <Column
            dataField={'stock'}
            caption={'stock'}
          />
          <Column
            dataField={'nombre_categoria'}
            caption={'Categoría'}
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
            visible={true}
            fixed={true}
            fixedPosition="right"
          >
            <ColumnButton
              icon="taskcomplete"
              hint={"Ficha Tecnica"}
              onClick={(evt) => props.openModalFichaTecnica(evt.row.data)}
            // visible={accessButton.editar ? true : false}
            />
            {/* <ColumnButton
              icon="image"
              hint={"Agregar productos relacionados"}
              onClick={editarRegistroImgList}
            // visible={accessButton.editar ? true : false}
            /> */}
            <ColumnButton
              icon="edit"
              hint={"Editar y Agregar fotos"}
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
      </div>
    </>
  );
}
export default ProductoListPage;