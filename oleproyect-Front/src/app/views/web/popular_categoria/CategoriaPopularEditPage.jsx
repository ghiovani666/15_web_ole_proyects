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

const CategoriaPopularEditPage = ({
  dataRowEditNew,
  titulo,
  cancelarEdicion,
  agregarCategoriaPopular,
  actualizarCategoriaPopular,
  ...props
}) => {
  const intl = useIntl();

  const grabar = (e) => {
    let result = e.validationGroup.validate();
    if (result.isValid) {

      const categoriaData = {
        ...dataRowEditNew,
         url_imagen:  props.imagenProfile? props.imagenProfile :null
      };

      if (dataRowEditNew.esNuevoRegistro) {
        agregarCategoriaPopular(categoriaData);
      } else {
        actualizarCategoriaPopular(categoriaData);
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
              dataField="nombre_categoria"
              label={{ text: "Nombre de la categoría" }}
              isRequired={true}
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
              dataField="url_direccion"
              label={{ text: "URL" }}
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

export default CategoriaPopularEditPage;