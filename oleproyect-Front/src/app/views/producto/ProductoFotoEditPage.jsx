import React, { useEffect, useState, useCallback, } from "react";
import { useIntl } from "react-intl";
import { styled, } from "@mui/material/styles";
import DataGrid, {
  Column,
  RowDragging,
  Button as ColumnButton,
} from 'devextreme-react/data-grid';
import Button from '@mui/material/Button';
import CloudUploadIcon from '@mui/icons-material/CloudUpload';
import { authJWTConfig } from "../../config";
export const DomainBackend = authJWTConfig.domain + "/";

const VisuallyHiddenInput = styled('input')({
  clip: 'rect(0 0 0 0)',
  clipPath: 'inset(50%)',
  height: 1,
  overflow: 'hidden',
  position: 'absolute',
  bottom: 0,
  left: 0,
  whiteSpace: 'nowrap',
  width: 1,
});

const ProductoFotoEditPage = props => {
  const { accessButton } = props;
  const intl = useIntl();

  const [dataOrdenImages, setDataOrdenImages] = useState(props.listarFotos);
  const [showDragIcons, setShowDragIcons] = useState(true);

  const handleChangeFoto = (selectedFile) => {
    props.agregarFotoProducto(selectedFile);
  };

  const cellEstadoRenderImg = e => {
    let url_imagen = e.data.url_imagen;
    return <img alt={''} height={'40rem'} src={url_imagen != null ? DomainBackend + url_imagen : `/assets/logos/subir_imagen.png`} />;
  };

  const onReorder = (e) => {

    const visibleRows = e.component.getVisibleRows();
    const fromIndex = dataOrdenImages.findIndex(item => item === visibleRows[e.fromIndex].data);
    const toIndex = dataOrdenImages.findIndex(item => item === visibleRows[e.toIndex].data);

    const updated = [...dataOrdenImages];
    const movedItem = updated.splice(fromIndex, 1)[0];
    updated.splice(toIndex, 0, movedItem);

    //  Asignar nuevo orden antes de guardar
    const dataConOrden = updated.map((item, index) => ({
      ...item,
      orden: index + 1
    }));

    setDataOrdenImages(dataConOrden);
    props.actualizarOrdenFoto(dataConOrden)

  };

  useEffect(() => {
    if (props.listarFotos) {
      setDataOrdenImages(props.listarFotos);
    }
  }, [props.listarFotos]);

  return (
    <div className="container mt-4">

      <Button
        component="label"
        role={undefined}
        variant="contained"
        tabIndex={-1}
        startIcon={<CloudUploadIcon />}
      >
        Agregar Imagen
        <VisuallyHiddenInput
          type="file"
          // onChange={(event) => console.log(event.target.files)}
          onChange={handleChangeFoto}
          multiple
        />
      </Button>

      <DataGrid
        keyExpr="RowIndex"
        className={'dx-card wide-card'}
        dataSource={dataOrdenImages}
        showBorders={false}
        focusedRowEnabled={true}
        defaultFocusedRowIndex={0}
        rowAlternationEnabled={true}
      >
        <RowDragging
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
          cellRender={cellEstadoRenderImg}
        />
        <Column
          type="buttons"
          visible={true}
        >
          <ColumnButton
            icon="trash"
            hint={"Eliminar"}
            onClick={(evt) => props.eliminarRegistroFotos(evt.row.data)}
            // visible={accessButton.eliminar ? true : false}
          />
        </Column>

      </DataGrid>
    </div>
  );
}

export default ProductoFotoEditPage;

