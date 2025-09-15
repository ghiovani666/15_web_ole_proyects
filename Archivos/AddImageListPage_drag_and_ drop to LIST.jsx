import React, { useEffect, useState } from "react";
import { styled, } from "@mui/material/styles";
import { useIntl, } from "react-intl";
import DataGrid, {
  Column,
  Pager,
  Paging,
  FilterRow,
  SearchPanel,
  // Editing, Summary, TotalItem
} from 'devextreme-react/data-grid';
import Button from "@mui/material/Button";
import DoneIcon from '@mui/icons-material/Done';
import { isNotEmpty } from "../../../utils/utils";
import { handleInfoMessages, toastSuccess } from "../../../components/notify-messages";

import { Avatar } from "@files-ui/react";
import Badge from "@mui/material/Badge";
import PhotoCameraIcon from "@mui/icons-material/PhotoCamera";
import List, { ItemDragging } from "devextreme-react/list";


import Table from '@mui/material/Table';
import TableBody from '@mui/material/TableBody';
import TableCell from '@mui/material/TableCell';
import TableContainer from '@mui/material/TableContainer';
import TableHead from '@mui/material/TableHead';
import TableRow from '@mui/material/TableRow';
import Paper from '@mui/material/Paper';

// STYLED COMPONENTS
const ContentBox = styled("div")(({ theme }) => ({
  margin: "2rem",
  [theme.breakpoints.down("sm")]: { margin: "1rem" }
}));

export function ProductInfo(item) {
  return (
    // <div className="clsAlignImagenProduct">
    //   {/* <img
    //     alt={item.Name}
    //     src={item.ImageSrc}
    //   /> */}
    //   <div>{item.id_cliente}</div>
    //   <div>{item.nombre}</div>
    // </div>

    <TableRow
      key={item.id_cliente}
      // sx={{ '&:last-child td, &:last-child th': { border: 0 } }}
    >
      <TableCell >
        {item.id_cliente}
      </TableCell>
      <TableCell align="right">{item.nombre}</TableCell>
      <TableCell align="right">#</TableCell>
    </TableRow>

  );
}

const AddImageListPage = props => {
  const intl = useIntl();
  const [selectedRow, setSelectedRow] = useState([]);
  const [imagenProfile, setImagenProfile] = useState(null);

  const seleccionarRegistroDblClick = evt => {
    if (evt.data === undefined) return;
    if (isNotEmpty(evt.data)) {
      props.verRegistroDblClick(evt.data);
    };
  }

  const seleccionarRegistro = evt => {
    if (evt.rowIndex === -1) return;
    if (isNotEmpty(evt.row.data)) setSelectedRow([{ ...evt.row.data }]);
    // if (isNotEmpty(evt.row.data)) {
    //   props.seleccionarRegistro(evt.row.data);
    // }
  }

  function aceptar() {
    if (selectedRow.length > 0) {
      props.selectData(selectedRow);
      props.showPopup.setisVisiblePopUp(!props.showPopup.isVisiblePopUp);
    } else {
      handleInfoMessages(intl.formatMessage({ id: "MESSAGES.SELECT.ROW" }));
    }
  }

  const handleChangeSource = (selectedFile) => {
    setImagenProfile(selectedFile)
  };

  return (
    <>
      <ContentBox className="mt-1">

        <div className="" >

          <Button
            className="clsBotonAceptar"
            variant="outlined"
            color="success"
            startIcon={<DoneIcon />}
            onClick={aceptar}
          />

          {/* PROFILE PHOTO */}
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
            <Avatar src={
              // imagenProfile ? imagenProfile : props.dataRowEditNew.url_imagen ? URL + props.dataRowEditNew.url_imagen : 
              `/assets/logos/subir_imagen.jpg`} alt="Avatar" onChange={handleChangeSource} />
          </Badge>
        </div>


        <TableContainer >
          <Table   aria-label="simple table">
            <TableHead>
              <TableRow>
                <TableCell>Orden</TableCell>
                <TableCell align="right">Nombre</TableCell>
                <TableCell align="right">#</TableCell>
              </TableRow>
            </TableHead>
            <TableBody>

              <List dataSource={props.listarDatos}
                keyExpr="id_cliente"
                itemRender={ProductInfo}
                allowItemDeleting={true}
                itemDeleteMode={"toggle"}
              >
                <ItemDragging
                  allowReordering={true}
                  group="tasks"
                  data="doingTasks"
                // dragDirection="vertical"
                // onDragStart={onDragStart}
                // onAdd={onAdd}
                // onRemove={onRemove}
                // onReorder={onReorder}
                ></ItemDragging>
              </List>


            </TableBody>
          </Table>
        </TableContainer>

        <DataGrid
          keyExpr="RowIndex"
          className={'dx-card wide-card'}
          dataSource={props.listarDatos}
          showBorders={false}
          focusedRowEnabled={true}
          defaultFocusedRowIndex={0}
          columnAutoWidth={true}
          rowAlternationEnabled={true}
          onFocusedRowChanged={seleccionarRegistro}
          onRowDblClick={seleccionarRegistroDblClick}
        >
          <Paging defaultPageSize={10} />
          <Pager showPageSizeSelector={true} showInfo={true} />
          <FilterRow visible={false} />
          <SearchPanel
            visible={true}
            highlightCaseSensitive={false}
          />
          <Column
            dataField={'id_cliente'}
            caption={'Orden'}
            width={"20%"}
            alignment={"center"}
          />
          <Column
            dataField={'nombre'}
            caption={'Nombre'}
            width={"25%"}
          />
        </DataGrid>




      </ContentBox>
    </>
  );
}
export default AddImageListPage;