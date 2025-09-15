import React, { useState } from "react";
import DataGrid, {
  Column,
  MasterDetail,
  Pager,
  Paging,
  FilterRow,
  SearchPanel,

  Editing,
  Popup,
  Form,
} from 'devextreme-react/data-grid';

import {
  Item,
} from "devextreme-react/form";
import CategoriaSubListPage from './CategoriaSubListPage';

const CategoriaListPage = props => {
  const { accessButton } = props;

  const [isTituloModal, setTituloModal] = useState(null);
  const [titulo,] = useState("Sub-Categoría");

  const handleCrearClick = (e) => {
    setTituloModal("Crear Categoría");
  };

  const handleEditarClick = (e) => {
    setTituloModal("Editar Categoría");
  };

  const onInsert = (e) => {
    props.agregarCategoria(e.data);
  };

  const onUpdate = (e) => {
    props.actualizarCategoria({ id_producto_categoria: e.oldData.id_producto_categoria, ...e.newData });
  };

  const onDelete = (e) => {
    props.eliminarRegistro(e.data);
  };

  return (
    <>
      <div className="container mt-3">
        <div className="clsProgramacionAlinearBotonCrear" >
          <h4 className="clsProgramacionAlinearBotonCrear-relative">
            {props.titulo}
          </h4>
        </div>
        <DataGrid
          keyExpr="RowIndex"
          className={'dx-card wide-card clsBotonCategoriaSubAgregar'}
          dataSource={props.listarCategorias}
          showBorders={false}
          focusedRowEnabled={true}
          defaultFocusedRowIndex={0}
          columnAutoWidth={true}
          rowAlternationEnabled={true}
          onRowInserted={onInsert}
          onRowUpdating={onUpdate}
          onRowRemoving={onDelete}
          onInitNewRow={handleCrearClick} // ← aquí capturas el evento
          onEditingStart={handleEditarClick}
        >
          <Paging defaultPageSize={10} />
          <Pager showPageSizeSelector={true} showInfo={true} />
          <FilterRow visible={false} />
          <SearchPanel
            visible={false}
            highlightCaseSensitive={true}
          />

          <Editing
            mode="popup"
            allowAdding={true}
            allowUpdating={true}
            allowDeleting={true}
            useIcons={true}
          >
            <Popup title={isTituloModal} showTitle={true} width={400} height={280} />
            <Form colCount={1}>
              <Item dataField="nombre" caption={'Nombre Categoria'} />
            </Form>
          </Editing>
          <Column
            dataField={'id_producto_categoria'}
            caption={'Código'}
            width={100}
            alignment={"center"}

          />
          <Column
            dataField={'nombre'}
            caption={'Nombre Categoria'}
          />
          <MasterDetail enabled={true} component={(opt) => CategoriaSubListPage({
            datosSubCategorias: opt.data.data,
            //  intl,
            titulo: titulo,
            registrarSubCategoria: props.registrarSubCategoria,
            actualizarSubCategoria: props.actualizarSubCategoria,
            eliminarSubCategoria: props.eliminarSubCategoria,
            // showButtons: true
          })} />
        </DataGrid>

      </div >
    </>
  );
}

export default CategoriaListPage;