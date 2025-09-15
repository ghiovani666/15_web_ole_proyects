import React, { useEffect, useState, useCallback, } from "react";
import DataGrid, {
  Column,
  Pager,
  Paging,
  FilterRow,
  Button as ColumnButton,
  SearchPanel,
} from 'devextreme-react/data-grid';
import Link from '@mui/material/Link';
import Chip from '@mui/material/Chip';
import FilterListIcon from '@mui/icons-material/FilterList';

const PedidosListPage = ({ toolContadores, accessButton, ...props }) => {
  const [filtarProEnable, setFiltarProEnable] = useState(0);

  const editarRegistro = evt => {
    props.editarRegistro(evt.row.data);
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
  const filtrarProductos = (isEtiqueta) => {
    setFiltarProEnable(isEtiqueta)
    props.setIsEstado(isEtiqueta);
  }


  return (
    <>
      <div className="container mt-4">


        <div className="clsProgramacionAlinearBotonCrear" >
          <h3 className="clsProgramacionAlinearBotonCrear-relative">
            {props.titulo}
          </h3>
          <div>
            <Chip
              label={`Ordenes ( ${toolContadores.total_pendientes} )`}
              variant={filtarProEnable === 1 ? "filled" : "outlined"}
              component="a"
              href="#basic-chip"
              className="me-2"
              icon={<FilterListIcon />}
              onClick={() => filtrarProductos(1)} // 1 = Perdientes
              clickable

            />
            <Chip
              label={`Deliverys ( ${toolContadores.total_deliverys} )`}
              variant={filtarProEnable === 4 ? "filled" : "outlined"}
              component="a"
              href="#basic-chip"
              className="me-2"
              icon={<FilterListIcon />}
              onClick={() => filtrarProductos(4)} // 4 = Enviado o en tránsito
              clickable

            />
            <Chip

              label={`Cancelados ( ${toolContadores.total_cancelados} )`}
              variant={filtarProEnable === 6 ? "filled" : "outlined"}
              className="me-2"
              icon={<FilterListIcon />}
              onClick={() => filtrarProductos(6)} // 6 =Cancelados
              clickable
            />

          </div>

        </div>
       <DataGrid
          keyExpr="RowIndex"
          className={'dx-card wide-card'}
          dataSource={props.listarPedidos}
          showBorders={false}
          focusedRowEnabled={true}
          defaultFocusedRowIndex={0}
          columnAutoWidth={true}
          // columnHidingEnabled={true}
          rowAlternationEnabled={true}

        >
          <Paging defaultPageSize={10} />
          <Pager showPageSizeSelector={true} showInfo={true} />
          <FilterRow visible={false} />
          <SearchPanel
            visible={true}
            highlightCaseSensitive={true}
          />
          <Column
            dataField={'id_pedido'}
            caption={'IdPedido'}
            width={60}
            alignment={"center"}
          />

          <Column
            dataField={'created_at'}
            caption={'Fecha'}
            width={100}
            dataType="date" format="dd/MM/yyyy" alignment={"center"}
          />

          <Column
            dataField={'codigo_pedido'}
            caption={'Código'}
            width={120}
            alignment={"center"}
          />


          <Column
            dataField={'cliente_nombre'}
            caption={'Cliente'}
            width={"20%"}

          />
          <Column
            dataField={'direccion_envio_ubicacion'}
            caption={'Dirección'}
            width={"30%"}


          />
          <Column
            dataField={'pro_cantidad'}
            caption={'Cantidad'}
            width={70}

          />
          <Column
            dataField={'pro_total'}
            caption={'Total S/'}
            width={70}
            alignment={"center"}
          />

          <Column
            type="buttons"
            visible={true}
            fixed={true}
            fixedPosition="right"
          >

            <ColumnButton
              icon="taskcomplete"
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
      </div>
    </>
  );
}
export default PedidosListPage;