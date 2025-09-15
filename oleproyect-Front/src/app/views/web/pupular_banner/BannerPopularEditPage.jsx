import React, { useEffect, useState } from "react";
import { useIntl } from "react-intl";
import Form, { Item, GroupItem, RequiredRule } from "devextreme-react/form";
import { PortletHeader, PortletHeaderToolbar } from "../../../partials/content/Portlet";
import { Button as ButtonDev } from "devextreme-react";
import { SimpleCard } from "app/components";

import { Avatar } from "@files-ui/react";
import Badge from "@mui/material/Badge";
import PhotoCameraIcon from "@mui/icons-material/PhotoCamera";

import { authJWTConfig } from "../../../config";
export const DomainBackend = authJWTConfig.domain + "/";


const BannerPopularEditPage = ({
  dataRowEditNew,
  titulo,
  cancelarEdicion,
  agregarBannerPopular,
  actualizarBannerPopular,
  ...props
}) => {
  const intl = useIntl();

  const grabar = (e) => {
    let result = e.validationGroup.validate();
    if (result.isValid) {
      const bannerData = {
        ...dataRowEditNew,
        url_imagen: props.imagenProfile ? props.imagenProfile : null
      };

      if (dataRowEditNew.esNuevoRegistro) {
        agregarBannerPopular(bannerData);
      } else {
        actualizarBannerPopular(bannerData);
      }
    }
  };

  const handleChangeSource = (selectedFile) => {
    props.setImagenProfile(selectedFile)
  };

  return (
    <div className="container mt-3">
      <PortletHeader
        title={titulo}
        toolbar={
          <PortletHeaderToolbar>
            <ButtonDev
              icon="save"
              type="default"
              hint="Grabar"
              onClick={grabar}
              useSubmitBehavior={true}
              validationGroup="FormEdicion"
            />
            <ButtonDev
              icon="remove"
              type="normal"
              stylingMode="outlined"
              onClick={cancelarEdicion}
            />
          </PortletHeaderToolbar>
        }
      />
      <SimpleCard>
        <Form formData={dataRowEditNew} validationGroup="FormEdicion">
          <GroupItem itemType="group" colCount={2} colSpan={2}>
            <Item
              dataField="titulo_principal"
              label={{ text: "Título Principal" }}
              isRequired={true}
            />
            <Item
              dataField="titulo_secundario"
              label={{ text: "Título Secundario" }}
            />
            <Item
              dataField="texto_descuento"
              label={{ text: "Texto Descuento" }}
            />
            <Item
              dataField="precio_desde"
              label={{ text: "Precio Desde" }}
              editorType="dxNumberBox"
              editorOptions={{
                format: "S/ #,##0.##",
                min: 0
              }}
            />
            <Item
              dataField="orden"
              label={{ text: "Orden" }}
              editorType="dxNumberBox"
              isRequired={true}
              editorOptions={{
                min: 0,
                step: 1
              }}
            />
            <Item
              dataField="Activo"
              label={{ text: intl.formatMessage({ id: "COMMON.ACTION.ESTADO" }) }}
              editorType="dxSelectBox"
              editorOptions={{
                items: props.estadoSimple,
                valueExpr: "Valor",
                displayExpr: "Descripcion",
              }}
            />


            <Item
              dataField="estilo_css"
              label={{ text: "Tipo Diseño" }}
              editorType="dxSelectBox"
              editorOptions={{
                items: [
                  { Valor: "col-sm-6 col-lg-3", Descripcion: "Normal" },
                  { Valor: "col-lg-6", Descripcion: "Largo" }
                ],
                valueExpr: "Valor",
                displayExpr: "Descripcion"
              }}
            />
            <Item
              dataField="url_direccion"
              label={{ text: "URL" }}
            />
            <Item>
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
                  />
                }
              >
                <Avatar
                  style={{
                    width: '160px',
                    height: '160px',
                    minWidth: '160px',
                    minHeight: '160px'
                  }}
                  src={props.imagenProfile ? props.imagenProfile : dataRowEditNew.url_imagen ? DomainBackend + dataRowEditNew.url_imagen : `/assets/logos/subir_imagen.png`} alt="Avatar" onChange={(e) => { handleChangeSource(e) }} />
              </Badge>
            </Item>
          </GroupItem>
        </Form>
      </SimpleCard>
    </div>
  );
};

export default BannerPopularEditPage;