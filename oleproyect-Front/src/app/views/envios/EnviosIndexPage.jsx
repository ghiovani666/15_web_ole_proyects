import React, { useEffect, useState, useCallback, useRef } from "react";
import { useIntl, injectIntl } from "react-intl";
import { WithLoandingPanel } from "../../utils/withLoandingPanel";
import UseAccesosObjetos from "../../utils/useAccesosObjetos";
import PreciosPesoListPage from "./PreciosPesoListPage";
import PreciosPesoEditPage from "./PreciosPesoEditPage";
import { listarPreciosPeso, importarPreciosPesoExcel, crearPrecioPeso, eliminarPrecioPeso, actualizarPrecioPeso, obtenerPrecioPeso, } from "../../api/envios.api";
import { handleErrorMessages, toastSuccess } from "../../components/notify-messages";
import ConfirmEnvio from "../../components/ConfirmEnvio";


const EnviosIndexPage = ({ setLoading, ...props }) => {
  const { perfil } = props.useAuth();
  const { accessButton } = UseAccesosObjetos({ perfil, id_menu: 16 });
  const fileInputRef = useRef(null);
  const intl = useIntl();

  const [titulo, setTitulo] = useState("Lista de Envios x Preso");
  const [modoEdicion, setModoEdicion] = useState(false);
  const [dataRowEditNew, setDataRowEditNew] = useState({});
  const [isVisible, setIsVisible] = useState(false);
  const [selected, setSelected] = useState(null);
  const [listarPrecios, setListarPrecios] = useState([]);
  // Funciones para Precios por Peso
  const nuevoPrecioPeso = () => {
    setDataRowEditNew({
      Activo: 'S',
      esNuevoRegistro: true,
      rango_min: 0,
      rango_max: 1,
      precio: 0
    });
    setTitulo(intl.formatMessage({ id: "ENVIO.TITULO.NUEVO_PRECIO" }));
    setModoEdicion(true);
  };
  const cancelarEdicion = () => {
    setModoEdicion(false);
    setTitulo("Lista de Envios x Preso");
    setDataRowEditNew({});
  };

  const editarPrecioPeso = (dataRow) => {
    setTitulo(intl.formatMessage({ id: "ENVIO.TITULO.EDITAR_PRECIO" }));
    setModoEdicion(true);
    obtenerRegistro(dataRow);
  };


  async function obtenerRegistro(dataRow) {
    const { id_precio_peso } = dataRow;
    if (id_precio_peso) {
      let datosAPI = await obtenerPrecioPeso({ id_precio_peso: id_precio_peso });

      // Obtenemos el registro completo de la API
      const recordFromApi = datosAPI.data[0];

      let horaRegresivaFormateada = null; // Inicializamos la variable para la hora formateada

      // Verificamos si hora_regresiva existe y es una cadena antes de intentar formatear
      if (recordFromApi.hora_regresiva && typeof recordFromApi.hora_regresiva === 'string') {
        const [hours, minutes, seconds] = recordFromApi.hora_regresiva.split(':').map(Number);
        // Creamos un objeto Date con la hora obtenida (la fecha base no importa para type="time")
        horaRegresivaFormateada = new Date(1970, 0, 1, hours, minutes, seconds);
      }

      // Creamos un nuevo objeto con todos los datos de la API
      // y sobrescribimos hora_regresiva con el objeto Date formateado (o null)
      const datosParaFormulario = {
        ...recordFromApi,
        hora_regresiva: horaRegresivaFormateada,
      };

      // Actualizamos el estado con los datos listos para el formulario
      setDataRowEditNew({ ...datosParaFormulario, esNuevoRegistro: false });
    }
  }

  // Estas funciones deben estar en el mismo archivo o importadas donde se utilizan.
  // Por ejemplo, en el componente padre que maneja el estado y las llamadas a la API.
  const agregarPrecioPeso = async (dataRow) => {
    setLoading(true);
    try {
      const params = {
        rango_min: dataRow.rango_min,
        rango_max: dataRow.rango_max,
        precio: dataRow.precio,
        Activo: dataRow.Activo, // Corregido: 'Activo' a 'activo' para consistencia
        // Nuevos campos agregados
        pago_contra_entrega: dataRow.pago_contra_entrega,
        hora_regresiva: dataRow.hora_regresiva,
        hora_regresiva_descripcion: dataRow.hora_regresiva_descripcion,

        paqueta_medidas: dataRow.paqueta_medidas,
        paquete_dimencion: dataRow.paquete_dimencion,
        address_id_departamento: dataRow.address_id_departamento,
        address_id_provincia: dataRow.address_id_provincia,
        address_ubigueo: dataRow.address_ubigueo,
        address_departamento: dataRow.address_departamento,
        address_provincia: dataRow.address_provincia,
        address_distrito: dataRow.address_distrito,
        address_direccion: dataRow.address_direccion,
      };

      await crearPrecioPeso(params);
      toastSuccess(intl.formatMessage({ id: "ENVIO.NOTIFICACION.PRECIO_CREADO" }));

      cargarDatosPrecios();
    } catch (error) {
      handleErrorMessages(intl.formatMessage({ id: "COMMON.ACTION.TITULO.ALERTA" }), error);
    } finally {
      setLoading(false);
    }
  };

  const actualizarPrecioPeso_ = async (dataRow) => {

    setLoading(true);
    try {
      const params = {
        rango_min: dataRow.rango_min,
        rango_max: dataRow.rango_max,
        precio: dataRow.precio,
        Activo: dataRow.Activo, // Corregido: 'Activo' a 'activo' para consistencia
        // Nuevos campos agregados
        pago_contra_entrega: dataRow.pago_contra_entrega,
        hora_regresiva: dataRow.hora_regresiva,
        hora_regresiva_descripcion: dataRow.hora_regresiva_descripcion,
        paqueta_medidas: dataRow.paqueta_medidas,
        paquete_dimencion: dataRow.paquete_dimencion,
        address_id_departamento: dataRow.address_id_departamento,
        address_id_provincia: dataRow.address_id_provincia,
        address_ubigueo: dataRow.address_ubigueo,
        address_departamento: dataRow.address_departamento,
        address_provincia: dataRow.address_provincia,
        address_distrito: dataRow.address_distrito,
        address_direccion: dataRow.address_direccion,
      };

      await actualizarPrecioPeso(dataRow.id_precio_peso, params);
      toastSuccess(intl.formatMessage({ id: "ENVIO.NOTIFICACION.PRECIO_ACTUALIZADO" }));
      setModoEdicion(false);
      cargarDatosPrecios();
    } catch (error) {
      handleErrorMessages(intl.formatMessage({ id: "COMMON.ACTION.TITULO.ALERTA" }), error);
    } finally {
      setLoading(false);
    }
  }

  const eliminarPrecioPeso_ = async (data, confirm) => {
    const { id_precio_peso } = data;
    if (!confirm) {
      setSelected(id_precio_peso);
      setIsVisible(true);
      return;
    }

    setLoading(true);
    try {
      await eliminarPrecioPeso(selected);
      toastSuccess(intl.formatMessage({ id: "COMMON.ACTION.MENSAJE.ACTUALIZADO" }));
      cargarDatosPrecios();
    } catch (error) {
      handleErrorMessages(intl.formatMessage({ id: "COMMON.ACTION.TITULO.ALERTA" }), error);
    } finally {
      setLoading(false);
    }
  };

  // Funciones auxiliares
  const cargarDatosPrecios = async () => {
    setLoading(true);
    try {
      const data = await listarPreciosPeso();
      setListarPrecios(data);
    } catch (error) {
      handleErrorMessages("Error al cargar precios por peso", error);
    } finally {
      setLoading(false);
    }
  };



  const handleImportExcel = async (event) => {
    const file = event.target.files[0];
    if (!file) return;

    // Validar que sea un archivo Excel
    const validExtensions = ['.xlsx', '.xls', '.csv'];
    const fileExtension = file.name.substring(file.name.lastIndexOf('.')).toLowerCase();

    if (!validExtensions.includes(fileExtension)) {
      handleErrorMessages("Error", "Por favor, seleccione un archivo Excel válido (.xlsx, .xls, .csv)");
      return;
    }

    try {
      setLoading(true);

      const formData = new FormData();
      formData.append('archivo_excel', file);

      // Debug: verifica que el FormData tenga el archivo
    console.log('FormData entries:');
    for (let [key, value] of formData.entries()) {
      console.log(key, value);
    }
    
      await importarPreciosPesoExcel(formData);
      toastSuccess(intl.formatMessage({ id: "ENVIO.NOTIFICACION.IMPORTACION_EXITOSA" }));
      // Recargar los datos
      cargarDatosPrecios();

      // Limpiar el input de archivo
      if (fileInputRef.current) {
        fileInputRef.current.value = "";
      }
    } catch (error) {
      handleErrorMessages("Error al importar archivo", error);
    } finally {
      setLoading(false);
    }
  };


  const triggerFileInput = () => {
    if (fileInputRef.current) {
      fileInputRef.current.click();
    }
  };


  useEffect(() => {
    cargarDatosPrecios();
  }, []);

  return (
    <>
      {modoEdicion ? (
        <PreciosPesoEditPage
          {...props}
          accessButton={accessButton}
          titulo={titulo}
          dataRowEditNew={dataRowEditNew}
          cancelarEdicion={cancelarEdicion}
          agregarRegistro={agregarPrecioPeso}
          actualizarRegistro={actualizarPrecioPeso_}
        />
      ) : (
        <div className="container mt-3">
          <>
            <PreciosPesoListPage
              {...props}
              accessButton={accessButton}
              titulo={titulo}
              listarPrecios={listarPrecios}
              nuevoRegistro={nuevoPrecioPeso}
              editarRegistro={editarPrecioPeso}
              eliminarRegistro={(e) => eliminarPrecioPeso_(e.data, false)}
              handleImportExcel={handleImportExcel}
              triggerFileInput={triggerFileInput}
              fileInputRef={fileInputRef}

            />
            <ConfirmEnvio
              tipo="precio_peso"
              isVisible={isVisible}
              setIsVisible={setIsVisible}
              onConfirm={() => eliminarPrecioPeso_(selected, true)}
            />
          </>

        </div>
      )}

    </>
  );
};

export default injectIntl(WithLoandingPanel(EnviosIndexPage));