import React, { useEffect, useState } from "react";
import { useIntl, injectIntl } from "react-intl";
import { listar, actualizar } from "../../../api/web_slider.api";
import SliderEditPage from "./SliderEditPage";
import BackgroundUploaderPage from "./BackgroundUploaderPage";
import { handleErrorMessages, handleSuccessMessages } from "../../../components/notify-messages";
import { WithLoandingPanel } from "../../../utils/withLoandingPanel";
import UseAccesosObjetos from "../../../utils/useAccesosObjetos";

const SliderIndexPage = (props) => {
  const { perfil } = props.useAuth();
  const { accessButton } = UseAccesosObjetos({ perfil, id_menu: 34 });
  const { setLoading } = props;
  const intl = useIntl();
  const [sliders, setSliders] = useState([]);
  const [slidersBanner, setSlidersBanner] = useState([]);

  const titulo = intl.formatMessage({ id: "COMMON.TITLE.SLIDER" });

  async function actualizarSlider(dataRow) {
    setLoading(true);
    const { id_slider, titulo, descripcion, urlFileTem, Activo } = dataRow;
    const formData = new FormData();
    formData.append("id_slider", id_slider);
    formData.append("titulo", titulo ?? null);
    formData.append("descripcion", descripcion ?? null);
    formData.append("image", urlFileTem);
    formData.append("Activo", Activo ?? 'S');

    try {
      await actualizar(formData);
      handleSuccessMessages("Información", intl.formatMessage({ id: "COMMON.ACTION.MENSAJE.ACTUALIZADO" }));

      // Actualizar la lista de sliders para reflejar los cambios
      obtenerSliders();
    } catch (err) {
      handleErrorMessages(intl.formatMessage({ id: "COMMON.ACTION.TITULO.ALERTA" }), err);
    } finally {
      setLoading(false);
    }
  }

  async function obtenerSliders() {
    setLoading(true);
    try {
      const response = await listar();
      // Filtra la respuesta para excluir el slider con id_slider '4'
      const slidersFiltrados = response.filter(item => item.id_slider !== 4);
      const slidersFiltradosBanner = response.filter(item => item.id_slider === 4);
      setSliders(slidersFiltrados);
      setSlidersBanner(slidersFiltradosBanner);
    } catch (err) {
      handleErrorMessages(intl.formatMessage({ id: "COMMON.ACTION.TITULO.ALERTA" }), err);
    } finally {
      setLoading(false);
    }
  }

  useEffect(() => {
    obtenerSliders();
  }, []);

  const backgroundData = {
    id_slider: "4", // Este es el ID específico que quieres actualizar
    url_imagen: slidersBanner[0]?.url_imagen,
    Activo: 'S',
    titulo: null,
    descripcion: null
  };

  return (
    <>
      {sliders.length > 0 &&
        sliders.map((item) => (
          <SliderEditPage
            key={item.id_slider}
            dataRowEditNew={item}
            actualizarSlider={actualizarSlider}
            titulo={titulo}
            accessButton={accessButton}
          />
        ))}

      {/* Nuevo componente para subir la imagen de fondo */}
      <BackgroundUploaderPage
        dataRowEditNew={backgroundData}
        actualizarSlider={actualizarSlider}
        setLoading={setLoading}
        accessButton={accessButton}
      />
    </>
  );
};

export default injectIntl(WithLoandingPanel(SliderIndexPage));