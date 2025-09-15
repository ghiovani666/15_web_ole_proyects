import React from "react";
import DataGrid, {
  Column,
  Pager,
  Paging,
  FilterRow,
  Button as ColumnButton,
  SearchPanel
} from 'devextreme-react/data-grid';
import { Button as ButtonDev } from 'devextreme-react';

import Link from '@mui/material/Link';
import { authJWTConfig } from "../../../config";
export const DomainBackend = authJWTConfig.domain + "/";

const BannerPopularListPage = ({
  accessButton,
  titulo,
  listarUsuario: banners,
  nuevoRegistro,
  editarRegistro,
  eliminarRegistro,
  ...props
}) => {
  const eliminarRegistro_ = evt => {
    const { id_banner_popular } = evt.row.data;
    eliminarRegistro(id_banner_popular, false);
  };
  const cellRenderImagen = e => {
    let imagen_ = e.data.url_imagen;
    const imgenURL = DomainBackend + imagen_; // URL de la  Imagen

    let css = <>
      <Link href="javascript:void(0);">
        <img className="devsite-landing-row-item-icon" height="64" loading="lazy" width="64" src={imgenURL} style={{ objectFit: "contain" }} ></img>
      </Link>
    </>;
    return css;
  };

  return (
    <div className="container mt-3">
      <div className="clsProgramacionAlinearBotonCrear mt-3">
        <h3 className="">
          {titulo}
        </h3>
        <ButtonDev
          icon="mdi mdi-plus"
          className="idRef65654 clsButtomOperation"
          type="default"
          onClick={nuevoRegistro}
          visible={accessButton.crear}
        />
      </div>
      <div className="row">
        <DataGrid
          keyExpr="id_banner_popular"
          className="dx-card wide-card"
          dataSource={banners}
          showBorders={false}
          focusedRowEnabled={true}
          defaultFocusedRowIndex={0}
          columnAutoWidth={true}
          rowAlternationEnabled={true}
        >
          <Paging defaultPageSize={10} />
          <Pager showPageSizeSelector={true} showInfo={true} />
          <FilterRow visible={false} />
          <SearchPanel visible={true} highlightCaseSensitive={true} />

          <Column dataField="id_banner_popular" caption="ID" width={100} alignment="center" />
          <Column dataField="titulo_principal" caption="Título Principal" />
          <Column dataField="titulo_secundario" caption="Título Secundario" />
          <Column dataField="texto_descuento" caption="Texto Descuento" />
          <Column
            dataField="precio_desde"
            caption="Precio Desde"
            dataType="number"
            format="S/ #,##0.##"
            width="10%"
            alignment="center"
          />
          <Column
            dataField="url_direccion"
            caption="URL"
            width="20%"
            cellRender={(e) => {
              if (!e.value) return null;
              return (
                <a
                  href={e.value}
                  target="_blank"
                  rel="noopener noreferrer"
                  style={{ color: '#1976d2', textDecoration: 'underline' }}
                >
                  {e.value}
                </a>
              );
            }}
          />
          <Column
            dataField={'url_imagen'}
            caption={'Imagen'}
            cellRender={cellRenderImagen}
          />
          {/* <Column
            caption="Imagen"
            cellRender={(e) => (
              e.data.url_imagen ? (
                <img
                  src={e.data.url_imagen}
                  alt={e.data.titulo_principal}
                  style={{ width: '50px', height: '50px', objectFit: 'cover' }}
                />
              ) : null
            )}
            width="10%"
            alignment="center"
          /> */}
          <Column dataField="orden" caption="Orden" width="10%" alignment="center" />
          <Column
            dataField="Activo"
            caption="Estado"
            width="10%"
            alignment="center"
            cellRender={(e) => (
              e.data.Activo === "S" ?
                <i className="mdi mdi-check-circle-outline clsFontSizeCheck" /> :
                <i className="mdi mdi-close-circle-outline clsFontSizeCheckRed" />
            )}
          />
          <Column type="buttons" fixedPosition="right">
            <ColumnButton
              icon="edit"
              hint="Editar"
              onClick={(e) => editarRegistro(e.row.data)}
            // visible={accessButton.editar}
            />
            <ColumnButton
              icon="trash"
              hint="Eliminar"
              onClick={eliminarRegistro_}
            // visible={accessButton.eliminar}
            />
          </Column>
        </DataGrid>
      </div>
    </div>
  );
};

export default BannerPopularListPage;