import React, { useEffect, useState, useRef, } from "react";
import { useIntl } from "react-intl";
import { styled, } from "@mui/material/styles";
import { SimpleCard, } from "app/components";
import FieldsetHeader from '../../../components/FieldsetHeader/FieldsetHeader';
import TextArea from 'devextreme-react/text-area';
import { TextBox } from 'devextreme-react/text-box';
import Grid from '@mui/material/Grid';
import Chip from '@mui/material/Chip';
import Stack from '@mui/material/Stack';

import { PortletHeader, PortletHeaderToolbar, } from "../../../partials/content/Portlet";
import { Button as ButtonDev } from "devextreme-react";

// STYLED COMPONENTS
const ContentBox = styled("div")(({ theme }) => ({
  margin: "2rem",
  [theme.breakpoints.down("sm")]: { margin: "1rem" }
}));

const FooterEditPage = props => {

  const intl = useIntl();
  const textRef_horarios = useRef(null);
  const textRef_somos = useRef(null);

  const textRef_facebook = useRef(null);
  const textRef_youtobe = useRef(null);
  const textRef_twitter = useRef(null);
  const textRef_instagram = useRef(null);
  const textRef_linkedin = useRef(null);
  const textRef_url_mapa = useRef(null);

  const textRef_direccion = useRef(null);
  const textRef_telefono = useRef(null);
  const textRef_email = useRef(null);

  const [sliderHorarios, setSliderHorarios] = useState(null);
  const [sliderSomos, setSliderSomos] = useState(null);

  const [sliderFacebook, setSliderFacebook] = useState(null);
  const [sliderYoutobe, setSliderYoutobe] = useState(null);
  const [sliderTwitter, setSliderTwitter] = useState(null);
  const [sliderInstagram, setSliderInstagram] = useState(null);
  const [sliderLinkedin, setSliderLinkedin] = useState(null);
    const [sliderUrlMapa, setSliderUrlMapa] = useState(null);

  const [sliderDireccion, setSliderDireccion] = useState(null);
  const [sliderTelefono, setSliderTelefono] = useState(null);
  const [sliderEmail, setSliderEmail] = useState(null);

  const [datosState, setDatosState] = useState({
    nuestros_horarios: ''

    , red_social_facebook: ''
    , red_social_youtobe: ''
    , red_social_twitter: ''
    , red_social_instagram: ''
    , red_social_linkedin: ''
    , url_mapa: ''

    , contacto_direccion: ''
    , contacto_telefono: ''
    , contacto_email: ''
    , sobre_la_empresa: ''
  });

  //============ ACCIONES MODALS ==========
  const modalOpen_ServicioCliente = () => {
    props.modalOpenDocument({ id_footer_terminos: 1 });
  };

  const modalOpen_TerminosYCondiciones = () => {
    props.modalOpenDocument({ id_footer_terminos: 2 });
  };

  const modalOpen_PoliticasPrivacidad = () => {
    props.modalOpenDocument({ id_footer_terminos: 3 });
  };

  const modalOpen_DeliveryInformacion = () => {
    props.modalOpenDocument({ id_footer_terminos: 4 });
  };

    const modalOpen_Devoluciones = () => {
    props.modalOpenDocument({ id_footer_terminos: 5 });
  };
    const modalOpen_Garantia = () => {
    props.modalOpenDocument({ id_footer_terminos: 6 });
  };
  function grabar(e) {
    const params = {
      id_footer: 1,
      nuestros_horarios: sliderHorarios, //TextArea
      sobre_la_empresa: sliderSomos, //TextArea
       url_mapa: sliderUrlMapa, //TextArea

      red_social_facebook: textRef_facebook.current.instance.option('value'),
      red_social_youtobe: textRef_youtobe.current.instance.option('value'),
      red_social_twitter: textRef_twitter.current.instance.option('value'),
      red_social_instagram: textRef_instagram.current.instance.option('value'),
      red_social_linkedin: textRef_linkedin.current.instance.option('value'),

      contacto_direccion: textRef_direccion.current.instance.option('value'),
      contacto_telefono: textRef_telefono.current.instance.option('value'),
      contacto_email: textRef_email.current.instance.option('value'),

    }
    props.actualizarFooter(params);
  }

  useEffect(() => {
    if (props.dataRowEditNew)
      setDatosState(props.dataRowEditNew)
  }, [props.dataRowEditNew])

  return (
    <>
      <ContentBox className="analytics">

        <PortletHeader
          title={props.titulo}
          toolbar={
            <PortletHeaderToolbar>
              <ButtonDev
                icon="save"
                type="default"
                hint={"Grabar"}
                onClick={grabar}
                useSubmitBehavior={true}
                validationGroup="FormEdicion"
              // visible={accessButton.crear ? true : false}
              />
            </PortletHeaderToolbar>
          }
        />
        <SimpleCard>
          <Grid container spacing={2}>
            <Grid item xs={6}>
              <TextArea
                id="txtArea_NuestrosHorarios"
                className="mt-3"
                height={160}
                ref={textRef_horarios}
                value={sliderHorarios ? sliderHorarios : datosState.nuestros_horarios}
                autoResizeEnabled={false}
                placeholder="Type..."
                label="Nuestros Horarios"
                stylingMode={'filled'}
                labelMode={'floating'}
                showClearButton={true}
                onValueChanged={(e) => { e.value ? setSliderHorarios(e.value) : setSliderHorarios(null), setDatosState({ nuestros_horarios: '' }) }}
              />
                <TextArea
                id="txtArea_url_mapa"
                className="mt-3"
                height={180}
                ref={textRef_url_mapa}
                value={sliderUrlMapa ? sliderUrlMapa : datosState.url_mapa}
                autoResizeEnabled={false}
                placeholder="Type..."
                label="URL del mapa"
                stylingMode={'filled'}
                labelMode={'floating'}
                showClearButton={true}
                onValueChanged={(e) => { e.value ? setSliderUrlMapa(e.value) : setSliderUrlMapa(null), setDatosState({ url_mapa: '' }) }}
              />
              
            </Grid>
            <Grid item xs={6} >
              <FieldsetHeader title={"Redes sociales"}>

                <TextBox
                  id="txt_Facebook"
                  label="Facebook"
                  ref={textRef_facebook}
                  value={sliderFacebook ? sliderFacebook : datosState.red_social_facebook}
                  placeholder="Type..."
                  stylingMode={'filled'}
                  labelMode={'floating'}
                  showClearButton={true}
                  onValueChanged={(e) => { e.value ? setSliderFacebook(e.value) : setSliderFacebook(null), setDatosState({ red_social_facebook: '' }) }}
                />

                <TextBox
                  className="mt-4 mb-3"
                  id="txt_Youotbe"
                  label="Youtube"
                  ref={textRef_youtobe}
                  value={sliderYoutobe ? sliderYoutobe : datosState.red_social_youtobe}
                  placeholder="Type..."
                  stylingMode={'filled'}
                  labelMode={'floating'}
                  showClearButton={true}
                  onValueChanged={(e) => { e.value ? setSliderYoutobe(e.value) : setSliderYoutobe(null), setDatosState({ red_social_youtobe: '' }) }}

                />

                <TextBox
                  className="mt-4 mb-3"
                  id="txt_twitter"
                  label="Tuitter"
                  ref={textRef_twitter}
                  value={sliderTwitter ? sliderTwitter : datosState.red_social_twitter}
                  placeholder="Type..."
                  stylingMode={'filled'}
                  labelMode={'floating'}
                  showClearButton={true}
                  onValueChanged={(e) => { e.value ? setSliderTwitter(e.value) : setSliderTwitter(null), setDatosState({ red_social_youtobe: '' }) }}

                />
                <TextBox
                  className="mt-4 mb-3"
                  id="txt_instagram"
                  label="Instagram"
                  ref={textRef_instagram}
                  value={sliderInstagram ? sliderInstagram : datosState.red_social_instagram}
                  placeholder="Type..."
                  stylingMode={'filled'}
                  labelMode={'floating'}
                  showClearButton={true}
                  onValueChanged={(e) => { e.value ? setSliderInstagram(e.value) : setSliderInstagram(null), setDatosState({ red_social_instagram: '' }) }}

                />

                <TextBox
                  className="mt-4 mb-3"
                  id="txt_linkedin"
                  label="Linkedin"
                  ref={textRef_linkedin}
                  value={sliderLinkedin ? sliderLinkedin : datosState.red_social_linkedin}
                  placeholder="Type..."
                  stylingMode={'filled'}
                  labelMode={'floating'}
                  showClearButton={true}
                  onValueChanged={(e) => { e.value ? setSliderLinkedin(e.value) : setSliderLinkedin(null), setDatosState({ red_social_linkedin: '' }) }}

                />
              </FieldsetHeader >
            </Grid>
          </Grid>

          <Grid container spacing={2}>
            <Grid item xs={6}>

              <TextArea
                id="txtArea_QuienesSomos"
                className="mt-3"
                height={160}
                ref={textRef_somos}
                value={sliderSomos ? sliderSomos : datosState.sobre_la_empresa}
                autoResizeEnabled={false}
                placeholder="Type..."
                label="Sobre la empresa"
                stylingMode={'filled'}
                labelMode={'floating'}
                showClearButton={true}
                onValueChanged={(e) => { e.value ? setSliderSomos(e.value) : setSliderSomos(null), setDatosState({ sobre_la_empresa: '' }) }}

              />
            </Grid>
            <Grid item xs={6} >
              <FieldsetHeader title={"Contáctenos"}>
                <TextBox
                  className="mt-4 mb-3"
                  id="txt_Direccion"
                  label="Dirección:"
                  ref={textRef_direccion}
                  value={sliderDireccion ? sliderDireccion : datosState.contacto_direccion}
                  placeholder="Type..."
                  stylingMode={'filled'}
                  labelMode={'floating'}
                  showClearButton={true}
                  onValueChanged={(e) => { e.value ? setSliderDireccion(e.value) : setSliderDireccion(null), setDatosState({ contacto_direccion: '' }) }}

                />
                <TextBox
                  className="mt-4 mb-3"
                  id="txt_telefono"
                  label="Teléfono:"
                  ref={textRef_telefono}
                  value={sliderTelefono ? sliderTelefono : datosState.contacto_telefono}
                  placeholder="Type..."
                  stylingMode={'filled'}
                  labelMode={'floating'}
                  showClearButton={true}
                  onValueChanged={(e) => { e.value ? setSliderTelefono(e.value) : setSliderTelefono(null), setDatosState({ contacto_telefono: '' }) }}
                />
                <TextBox
                  className="mt-4 mb-3"
                  id="txt_email"
                  label="Email:"
                  ref={textRef_email}
                  value={sliderEmail ? sliderEmail : datosState.contacto_email}
                  placeholder="Type..."
                  stylingMode={'filled'}
                  labelMode={'floating'}
                  showClearButton={true}
                  onValueChanged={(e) => { e.value ? setSliderEmail(e.value) : setSliderEmail(null), setDatosState({ contacto_email: '' }) }}
                />
              </FieldsetHeader >
            </Grid>
          </Grid>

          <FieldsetHeader title={"Seleccione la opción"}>
            <Stack direction="row" spacing={1} className="mb-3">
              <Chip
                label="Servicio al cliente"
                variant="outlined"
                onClick={modalOpen_ServicioCliente}
              />
              <Chip
                label="Terminos & Condiciones"
                variant="outlined"
                onClick={modalOpen_TerminosYCondiciones}
              />
              <Chip
                label="Política de privacidad"
                variant="outlined"
                onClick={modalOpen_PoliticasPrivacidad}
              />
              <Chip
                label="Delivery Information"
                variant="outlined"
                onClick={modalOpen_DeliveryInformacion}
              />
  <Chip
                label="Devoluciones"
                variant="outlined"
                onClick={modalOpen_Devoluciones}
              />
                <Chip
                label="Garantía"
                variant="outlined"
                onClick={modalOpen_Garantia}
              />
            </Stack>
          </FieldsetHeader >
        </SimpleCard>

      </ContentBox>
    </>
  );
}

export default FooterEditPage;

