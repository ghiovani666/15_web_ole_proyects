import React, { useEffect, useState } from "react";
import { useIntl, injectIntl } from "react-intl";
import { listar, actualizar } from "../../../api/web_about.api";
import AboutEditPage from "./AboutEditPage";
import { handleErrorMessages, handleSuccessMessages } from "../../../components/notify-messages";
import { WithLoandingPanel } from "../../../utils/withLoandingPanel";
import UseAccesosObjetos from "../../../utils/useAccesosObjetos";

const AboutIndexPage = (props) => {
  const { perfil } = props.useAuth();
  const { accessButton } = UseAccesosObjetos({ perfil, id_menu: 34 });
  const { setLoading } = props;
  const intl = useIntl();
  const [aboutItems, setAboutItems] = useState([]);

  const handleUpdate = async (dataRow) => {
    setLoading(true);
    const formData = new FormData();
    formData.append("id_about", dataRow.id_about);
    formData.append("titulo", dataRow.titulo);
    formData.append("descripcion", dataRow.descripcion);
    formData.append("image", dataRow.urlFileTem);
    formData.append("Activo", dataRow.Activo);

    try {
      await actualizar(formData);
      handleSuccessMessages(
        "Información",
        intl.formatMessage({ id: "COMMON.ACTION.MENSAJE.ACTUALIZADO" })
      );
      fetchAboutData();
    } catch (err) {
      handleErrorMessages(
        intl.formatMessage({ id: "COMMON.ACTION.TITULO.ALERTA" }),
        err
      );
    } finally {
      setLoading(false);
    }
  };

  const fetchAboutData = async () => {
    setLoading(true);
    try {
      const response = await listar();
      // Asegurar que siempre sea un array
      const items = Array.isArray(response) ? response : [response];
      setAboutItems(items);
    } catch (err) {
      handleErrorMessages(
        intl.formatMessage({ id: "COMMON.ACTION.TITULO.ALERTA" }),
        err
      );
    } finally {
      setLoading(false);
    }
  };

  useEffect(() => {
    fetchAboutData();
  }, []);

  if (aboutItems.length === 0) {
    return <div>Cargando datos...</div>;
  }

  return (
    <>
      {aboutItems.map((item) => (
        <AboutEditPage
          key={item.id_about || item.titulo}
          data={item}
          onUpdate={handleUpdate}
          title={item.titulo || "Nosotros"}
          accessButton={accessButton}
        />
      ))}
    </>
  );
};

export default injectIntl(WithLoandingPanel(AboutIndexPage));