import React, { useEffect, useState, useCallback } from "react";
import { styled, } from "@mui/material/styles";
import { useIntl, } from "react-intl";
import DataGrid, {
  Column,
  Pager,
  Paging,
  RowDragging,
  FilterRow,
  SearchPanel,
  Button as ColumnButton,
  // Editing, Summary, TotalItem
} from 'devextreme-react/data-grid';

import Button from "@mui/material/Button";
import DoneIcon from '@mui/icons-material/Done';
import AddIcon from '@mui/icons-material/Add';
import { isNotEmpty } from "../../../utils/utils";
import { handleInfoMessages, toastSuccess } from "../../../components/notify-messages";
import { authJWTConfig } from "../../../config";
export const domainPage = authJWTConfig.domain + "/";
import { Avatar } from "@files-ui/react";
import Badge from "@mui/material/Badge";
import PhotoCameraIcon from "@mui/icons-material/PhotoCamera";

// STYLED COMPONENTS
const ContentBox = styled("div")(({ theme }) => ({
  margin: "2rem",
  [theme.breakpoints.down("sm")]: { margin: "1rem" }
}));

const AddImageListPage = props => {
  const intl = useIntl();

  const [imagenProfile, setImagenProfile] = useState(null);
  const [showDragIcons, setShowDragIcons] = useState(true);
  const [tasks, setTasks] = useState(null);

  console.log('%c [test]-38', 'font-size:13px; background:pink; color:#bf2c9f;', tasks)
  // console.log('%c [test]-38', 'font-size:13px; background:pink; color:#bf2c9f;', props.listarDatos)
useEffect(()=>{
  if(props.listarDatos)
    setTasks(props.listarDatos)
},[props.listarDatos])
  function grabar() {
    if (imagenProfile) {
      props.agregarMaterial(imagenProfile);
      setImagenProfile(null)
    }
  }

  const handleChangeSource = (selectedFile) => {
    setImagenProfile(selectedFile)
  };

  const onReorder = useCallback((e) => {

    const visibleRows = e.component.getVisibleRows();
    // console.log('%c [test]-70', 'font-size:13px; background:pink; color:#bf2c9f;', visibleRows[e.toIndex].data)
    // console.log('%c [test]-70', 'font-size:13px; background:pink; color:#bf2c9f;', e.itemData)

    const { id_producto_imagen: id_producto_imagen_old, orden: orden_old } = visibleRows[e.toIndex].data; //row OLD
    const { id_producto_imagen: id_producto_imagen_new, orden: orden_new } = e.itemData; //row NEW
    const params = {
      id_producto_imagen_old: id_producto_imagen_old, orden_old: orden_old,
      id_producto_imagen_new: id_producto_imagen_new, orden_new: orden_new
    }
    const newTasks = [...tasks];
   console.log('%c [test]-69', 'font-size:13px; background:pink; color:#bf2c9f;', e.toIndex)
 
    const toIndex = newTasks.findIndex((item) => {
       // console.log('%c [test]-70', 'font-size:13px; background:pink; color:#bf2c9f;', item.orden)
      // console.log('%c [test]-69', 'font-size:13px; background:pink; color:#bf2c9f;', visibleRows[e.toIndex].data.orden)
     return  item.orden ===  visibleRows[e.toIndex].data.orden

     } );
    
    const fromIndex = newTasks.findIndex((item) => item.orden === parseInt(e.itemData.orden));
    // console.log('%c [test]-71', 'font-size:13px; background:pink; color:#bf2c9f;', fromIndex)
    // console.log('%c [test]-69', 'font-size:13px; background:pink; color:#bf2c9f;', toIndex)
    

    newTasks.splice(fromIndex, 1);
    newTasks.splice(toIndex, 0, e.itemData);
    //newTasks.sort((a, b) => b.orden - a.orden);


    setTasks(newTasks);
    //Se actualiza sin refrescar - Solo en el backend se actualiza

    //props.actualizarImagenOrden(params)
  }, [props.listarDatos],);

  const cellEstadoRender = e => {
    let url_imagen = e.data.url_imagen;
    return <img alt={''} height={'40rem'} src={url_imagen != null ? domainPage + url_imagen : `/assets/logos/subir_imagen.jpg`} />;
  };

  const eliminarRegistro = evt => {
    props.eliminarRegistro(evt.row.data);
  };

  return (
    <>
      <ContentBox className="mt-1">
        <div className="clsAlignUploadImagen text-center" >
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
            <Avatar src={imagenProfile ? imagenProfile : `/assets/logos/subir_imagen.jpg`} alt="Avatar" onChange={handleChangeSource} />
          </Badge>

          <Button
            className="clsBotonAceptar"
            variant="outlined"
            color="success"
            startIcon={<AddIcon />}
            onClick={grabar}
          />
        </div>

        <DataGrid
          keyExpr="orden"
          className={'dx-card wide-card'}
          dataSource={tasks}

          // dataSource={props.listarDatos}
          showBorders={false}
          focusedRowEnabled={true}
          defaultFocusedRowIndex={0}
          // columnAutoWidth={true}
          rowAlternationEnabled={true}
        >
          <RowDragging
            // width={"20%"}
            allowReordering={true}
            onReorder={onReorder}
            showDragIcons={showDragIcons}
          />

          <Column
            dataField={'orden'}
            caption={'Orden'}
            alignment={"center"}
          />
          <Column
            dataField={'nombre'}
            caption={'Imagen'}
            cellRender={cellEstadoRender}
          />

          <Column
            type="buttons"
            visible={true}
          >
            <ColumnButton
              icon="trash"
              hint={"Eliminar"}
              onClick={eliminarRegistro}
            />

          </Column>

        </DataGrid>
      </ContentBox>
    </>
  );
}
export default AddImageListPage;