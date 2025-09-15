import React, { useEffect, useState, useRef,} from "react";
import { useIntl } from "react-intl";
import { styled, } from "@mui/material/styles";
import { SimpleCard, } from "app/components";
import TextArea from 'devextreme-react/text-area';
import Grid from '@mui/material/Grid';
import Button from '@mui/material/Button';
import DeleteIcon from '@mui/icons-material/Delete';
import { Avatar } from "@files-ui/react";
import Badge from "@mui/material/Badge";

import { PortletHeader, PortletHeaderToolbar, } from "../../../partials/content/Portlet";
import PhotoCameraIcon from "@mui/icons-material/PhotoCamera";
import FieldsetHeader from '../../../components/FieldsetHeader/FieldsetHeader';
import { authJWTConfig } from "../../../config";
export const DomainBackend = authJWTConfig.domain + "/";

// STYLED COMPONENTS
const ContentBox = styled("div")(({ theme }) => ({
  margin: "2rem",
  [theme.breakpoints.down("sm")]: { margin: "1rem" }
}));

const SliderEditPage = props => {
  console.log('%c [test]-25', 'font-size:13px; background:pink; color:#bf2c9f;', props)
  const {
    titulo
    , descripcion
    , url_imagen

  } = props.dataRowEditNew;
 
  const intl = useIntl();
  const textRef_Volumen = useRef(null);
  const textRef_Volumen2 = useRef(null);
  const [sliderTitulo, setSliderTitulo] = useState(null);
  const [sliderDescripcion, setSliderDescripcion] = useState(null);
  const [imagenProfile, setImagenProfile] = useState(null);
  const [myTextArea, setTextArea] = useState(null);
  const [myTextArea2, setTextArea2] = useState(null);

  function grabar(e) {

    // textRef.current.instance.option('value')
    console.log('%c [test]-44', 'font-size:13px; background:pink; color:#bf2c9f;', textRef_Volumen.current.instance.option('value'))
    const params = {
      id_slider: props.dataRowEditNew.id_slider, //TextArea
      // titulo: sliderTitulo ? sliderTitulo : myTextArea.option('value'),
      // descripcion: sliderDescripcion ? sliderDescripcion : myTextArea2.option('value'),
      titulo:  textRef_Volumen.current.instance.option('value'),
      descripcion: textRef_Volumen2.current.instance.option('value'),
      urlFileTem: imagenProfile,
      Activo: 'S',
    }
  
    props.actualizarSlider(params);
  }

  const maximoRegistros = 500;

  const changeTitulo = (e) => {
    // let arrayCadena_ = e.value.split('\n');
    // let texto_ = arrayCadena_.slice(0, maximoRegistros).join('\n');
    setSliderTitulo(e.value)
  }
  const changeDescripcion = (e) => {
    // let arrayCadena = e.value.split('\n');
    // let texto = arrayCadena.slice(0, maximoRegistros).join('\n');
    setSliderDescripcion(e.value)
  }


  const handleChangeSource = (selectedFile) => {
    setImagenProfile(selectedFile)
  };

  const cargarReferencia = (e) => {
    if (myTextArea === null) {
      setTextArea(e.component);
    }
  }
  const cargarReferencia2 = (e) => {
    if (myTextArea2 === null) {
      setTextArea2(e.component);
    }
  }
  return (
    <>
      <ContentBox className="analytics">

        <PortletHeader
          // title={props.titulo}
          title={props.titulo}
          toolbar={
            <PortletHeaderToolbar>
              <Button
                variant="outlined"
                // visible={accessButton.crear ? true : false}
                onClick={grabar}
                startIcon={<DeleteIcon />}>
                Grabar
              </Button>

            </PortletHeaderToolbar>
          }
        />
        <SimpleCard>
          <Grid container spacing={2}>
            <Grid item xs={4}>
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
                <Avatar src={imagenProfile ? imagenProfile : url_imagen ? DomainBackend + url_imagen : `/assets/logos/subir_imagen.jpg`} alt="Avatar" onChange={handleChangeSource} />
              </Badge>

            </Grid>
            <Grid item xs={8} >
              <FieldsetHeader title={`Slider : ${props.dataRowEditNew.id_slider}`}>

                <TextArea
                  id="txtArea_titulo"
                  ref={textRef_Volumen}
                  className="mt-3"
                  height={80}
                  value={sliderTitulo}
                  inputAttr={{ showClearButton: true }}
                  // autoResizeEnabled={false}
                  placeholder="Type..."
                  label="Título"
                  stylingMode={'filled'}
                  labelMode={'floating'}
                  showClearButton={true}
 
                  onValueChanged={(e) => {
                    setSliderTitulo(e.value)
                  }}
                  // onInitialized={cargarReferencia}
                />

                <TextArea
                  id="txtArea_descripcion"
                  ref={textRef_Volumen2}
                  className="mt-3"
                  height={80}
                  value={descripcion}
                  inputAttr={{ showClearButton: true }}
                  autoResizeEnabled={false}
                  placeholder="Type..."
                  label="Descripción"
                  stylingMode={'filled'}
                  labelMode={'floating'}
                  showClearButton={true}
                  // onValueChanged={changeDescripcion}
                  // onInitialized={cargarReferencia2}
                />

              </FieldsetHeader >
            </Grid>
          </Grid>

        </SimpleCard>

      </ContentBox>
    </>
  );
}

export default SliderEditPage;

