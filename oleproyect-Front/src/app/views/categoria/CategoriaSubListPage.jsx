import React, { useEffect, useState } from "react";
import DataGrid, {
  Column,
  Editing,
  Popup,
  Form,
} from 'devextreme-react/data-grid';
import {
  Item,
} from "devextreme-react/form";

import {
  listar_obtener,
} from "../../api/producto_categoria_sub.api";

//Definir el hijo que tiene tipo equipo...............................................
const CategoriaSubListPage = props => {
  // const { intl } = props;
  const [isTituloModal, setTituloModal] = useState(null);
  let { id_producto_categoria, } = props.datosSubCategorias;
  const [dataSource, setDataSource] = useState([]);

  const handleCrearClick = (e) => {
    setTituloModal("Crear Sub-Categoría");
  };

  const handleEditarClick = (e) => {
    setTituloModal("Editar Sub-Categoría");
  };

  const onInsert = (e) => {
    props.registrarSubCategoria({ id_producto_categoria: id_producto_categoria, ...e.data });
  };

  const onUpdate = (e) => {
    props.actualizarSubCategoria({ id_producto_categoria_sub: e.oldData.id_producto_categoria_sub, ...e.newData });
  };

  const onDelete = (e) => {
    props.eliminarSubCategoria(e.data);
  };

  useEffect(() => {
    listar();
  }, []);

  async function listar() {
    await listar_obtener({ id_producto_categoria: id_producto_categoria })
      .then(response => {
        setDataSource(response);
      }).finally(() => { });
  }

  return (
    <>
      <DataGrid
        dataSource={dataSource}
        keyExpr="RowIndex"
        showBorders={false}
        focusedRowEnabled={true}
        defaultFocusedRowIndex={0}
        columnAutoWidth={true}
        rowAlternationEnabled={true}
        //  headerFilter={{ visible: true }}
        onRowInserted={onInsert}
        onRowUpdating={onUpdate}
        onRowRemoving={onDelete}
        onInitNewRow={handleCrearClick} // ← aquí capturas el evento
        onEditingStart={handleEditarClick}

      >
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
        <Column dataField="id_producto_categoria_sub" caption={"Código"} width={"30%"} alignment={"center"} />
        <Column dataField="nombre" caption={"Nombre Sub-Categoria"} width={"50%"} />

      </DataGrid>

    </>
  );
};

export default CategoriaSubListPage;