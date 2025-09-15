import React, { useEffect, useState, } from "react";
import { useIntl, injectIntl } from "react-intl";
import {
  obtener,
  actualizar,
} from "../../../api/web_slider.api";
import SliderEditPage from "./SliderEditPage";
import { handleErrorMessages, toastSuccess } from "../../../components/notify-messages";
//1. Permisos
import { WithLoandingPanel } from "../../../utils/withLoandingPanel";
import UseAccesosObjetos from "../../../utils/useAccesosObjetos";
import ModalDocumentIndexPage from "../../../partials/components/modal_footer/ModalDocumentIndexPage";




import PropTypes from 'prop-types';
import Tabs from '@mui/material/Tabs';
import Tab from '@mui/material/Tab';
import Box from '@mui/material/Box';



function CustomTabPanel(props) {
  const { children, value, index, ...other } = props;

  return (
    <div
      role="tabpanel"
      hidden={value !== index}
      id={`simple-tabpanel-${index}`}
      aria-labelledby={`simple-tab-${index}`}
      {...other}
    >
      {value === index && <Box sx={{ p: 3 }}>{children}</Box>}
    </div>
  );
}

CustomTabPanel.propTypes = {
  children: PropTypes.node,
  index: PropTypes.number.isRequired,
  value: PropTypes.number.isRequired,
};

function a11yProps(index) {
  return {
    id: `simple-tab-${index}`,
    'aria-controls': `simple-tabpanel-${index}`,
  };
}




const SliderIndexPage = props => {




  const [value, setValue] = React.useState(0);

  const handleChange = (event, newValue) => {
    //obtenerRegistro(newValue + 1);
    console.log('%c [test]-83', 'font-size:13px; background:pink; color:#bf2c9f;', newValue)
    setValue(newValue);
  };









  //1. Permisos.
  const { perfil } = props.useAuth();
  const { accessButton } = UseAccesosObjetos({ perfil, id_menu: 34 });

  const { setLoading } = props;
  const intl = useIntl();
  const [titulo, setTitulo] = useState("Descripción del Slider");
  const [dataRowEditNew, setDataRowEditNew] = useState({});
  const [visibleModalFooter, setVisibleModalFooter] = useState(false);
  const [idFooterTerminos, setIdFooterTerminos] = useState(0);
  const [imagenProfile, setImagenProfile] = useState(null);



  async function actualizarSlider(dataRow) {
    console.log('%c [test]-92', 'font-size:13px; background:pink; color:#bf2c9f;', dataRow)

    // const { id_slider, titulo, descripcion, urlFileTem, Activo, } = dataRow;
    // setLoading(true);
    // const formData = new FormData();
    // formData.append("id_slider", id_slider);
    // formData.append("titulo", titulo);
    // formData.append("descripcion", descripcion);
    // formData.append("image", urlFileTem);
    // formData.append("Activo", Activo);

    // await actualizar(formData).then(response => { //response: Sale 1 como resultado
    //   handleSuccessMessages("Información", intl.formatMessage({ id: "SEGURIDAD.USUARIOS.CREAR_USUARIO.MESSAGES.EXITO.ACTUALIZAR" }));
    // }).catch(err => {
    //   handleErrorMessages(intl.formatMessage({ id: "SEGURIDAD.USUARIOS.CREAR_USUARIO.MESSAGES.EXITO.ALERTA" }), err);
    // }).finally(() => { setLoading(false); });

  }



  async function obtenerRegistro(id_slider) {
    let datos = await obtener({ id: id_slider });
    setDataRowEditNew({ ...datos[0], esNuevoRegistro: false });
  }

  useEffect(() => {
    obtenerRegistro(1);
  }, []);

  return (
    <>
      <Box sx={{ width: '100%' }}>
        <Box sx={{ borderBottom: 1, borderColor: 'divider' }}>
          <Tabs value={value} onChange={handleChange} aria-label="basic tabs example">
            <Tab label="Slider 1" {...a11yProps(0)} />
            <Tab label="Slider 2" {...a11yProps(1)} />
            <Tab label="Slider 3" {...a11yProps(2)} />
          </Tabs>
        </Box>
        {[0, 1, 2].map((item, index) => (
          <CustomTabPanel value={value} index={index}>
            <SliderEditPage
              dataRowEditNew={dataRowEditNew}
              actualizarSlider={actualizarSlider}
              titulo={titulo}
              accessButton={accessButton}
              setImagenProfile={setImagenProfile}
              imagenProfile={imagenProfile}
            />
          </CustomTabPanel>
        ))
        }
      </Box>

    </>
  );
}

export default injectIntl(WithLoandingPanel(SliderIndexPage));