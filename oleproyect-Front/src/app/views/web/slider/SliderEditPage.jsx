import React, { useState, useEffect } from "react";
import { useIntl } from "react-intl";
import { styled } from "@mui/material/styles";
import { SimpleCard } from "app/components";
import TextArea from 'devextreme-react/text-area';
import Grid from '@mui/material/Grid';
import Button from '@mui/material/Button';
import SaveIcon from '@mui/icons-material/Save';
import { Avatar } from "@files-ui/react";
import Badge from "@mui/material/Badge";
import { PortletHeader, PortletHeaderToolbar } from "../../../partials/content/Portlet";
import PhotoCameraIcon from "@mui/icons-material/PhotoCamera";
import FieldsetHeader from '../../../components/FieldsetHeader/FieldsetHeader';
import { authJWTConfig } from "../../../config";

export const DomainBackend = authJWTConfig.domain + "/";

const ContentBox = styled("div")(({ theme }) => ({
  margin: "2rem",
  [theme.breakpoints.down("sm")]: { margin: "1rem" }
}));

const SliderEditPage = ({ dataRowEditNew, actualizarSlider, titulo, accessButton }) => {
  const intl = useIntl();
  const [sliderData, setSliderData] = useState(dataRowEditNew);
  const [imagenProfile, setImagenProfile] = useState(null);

  useEffect(() => {
    setSliderData(dataRowEditNew);
    setImagenProfile(null); // Reiniciar la imagen al cambiar de slider
  }, [dataRowEditNew]);

  const handleInputChange = (field) => (e) => {
    setSliderData({
      ...sliderData,
      [field]: e.value
    });
  };

  const handleImageChange = (e) => {
    // Aquí podrías agregar validaciones de tipo de archivo y tamaño
    setImagenProfile(e);
  };

  const handleSave = () => {
    // Validar que los campos no estén vacíos antes de enviar
    if (!sliderData.titulo) {
      // Manejar error: título es obligatorio
      alert('El título es obligatorio.');
      return;
    }
    // Si la validación pasa, llama a la función de actualización
    const params = {
      id_slider: sliderData.id_slider,
      titulo: sliderData.titulo,
      descripcion: sliderData.descripcion,
      urlFileTem: imagenProfile,
      Activo: 'S',
    };
    actualizarSlider(params);
  };

  return (
    <ContentBox className="analytics">
      <PortletHeader
        title={`${titulo} : ${sliderData.id_slider}`}
        toolbar={
          <PortletHeaderToolbar>
            <Button
              variant="outlined"
              onClick={handleSave}
              startIcon={<SaveIcon />}
              // visible={accessButton.crear ? true : false}
            >
              Grabar
            </Button>
          </PortletHeaderToolbar>
        }
      />
      <SimpleCard>
        <Grid container spacing={2}>
          <Grid item xs={4}>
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
                src={imagenProfile ? imagenProfile : (sliderData.url_imagen ? DomainBackend + sliderData.url_imagen : "/assets/logos/subir_imagen.png")}
                alt="Avatar"
                onChange={handleImageChange}
              />
            </Badge>
          </Grid>
          <Grid item xs={8}>
            <FieldsetHeader title={`Slider : ${sliderData.id_slider}`}>
              <TextArea
                id="txtArea_titulo"
                className="mt-3"
                height={80}
                value={sliderData.titulo}
                autoResizeEnabled={false}
                placeholder="Type..."
                label="Título"
                stylingMode="filled"
                labelMode="floating"
                showClearButton
                onValueChanged={handleInputChange('titulo')}
              />
              <TextArea
                id="txtArea_descripcion"
                className="mt-3"
                height={80}
                value={sliderData.descripcion}
                autoResizeEnabled={false}
                placeholder="Type..."
                label="Descripción"
                stylingMode="filled"
                labelMode="floating"
                showClearButton
                onValueChanged={handleInputChange('descripcion')}
              />
            </FieldsetHeader>
          </Grid>
        </Grid>
      </SimpleCard>
    </ContentBox>
  );
};

export default SliderEditPage;