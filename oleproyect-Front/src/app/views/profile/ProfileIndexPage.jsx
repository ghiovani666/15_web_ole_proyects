import React, { useEffect, useState, } from "react";
import { useIntl, injectIntl } from "react-intl";
import {
  obtener,
  listar,
  crear,
  actualizar,
  eliminar,
} from "../../api/usuario.api";


import Grid from "@mui/material/Grid2";
import { styled, useTheme } from "@mui/material/styles";
import ProfileCard from "./components/ProfileCard";
import SettingsCard from "./components/SettingsCard";
import { handleErrorMessages, toastSuccess, handleSuccessMessages } from "../../components/notify-messages";
import { isNotEmpty, } from "../../utils/utils";
// STYLED COMPONENTS
const ContentBox = styled("div")(({ theme }) => ({
  margin: "2rem",
  [theme.breakpoints.down("sm")]: { margin: "1rem" }
}));

//1. Permisos
import { WithLoandingPanel } from "../../utils/withLoandingPanel";
import UseAccesosObjetos from "../../utils/useAccesosObjetos";

const ProfileIndexPage = props => {

  //1. Permisos.
  const { perfil, user } = props.useAuth();
  const [imagenProfile, setImagenProfile] = React.useState(null);
  // const { accessButton } = UseAccesosObjetos({ perfil, id_menu: 21 });
  const intl = useIntl();

  const { setLoading } = props;
  const [titulo, setTitulo] = useState("Perfil");
  const [dataRowEditNew, setDataRowEditNew] = useState({});
  const [dataFileBase64, setDataFileBase64] = useState(null);

  async function obtenerRegistro() {
    setLoading(true);
    const id_usuario = user.id;
    await obtener({ id: id_usuario }).then(response => {
      setDataFileBase64(response.fileBase64)
      setDataRowEditNew({ ...response[0], esNuevoRegistro: false });
    }).catch(err => {
      handleErrorMessages(intl.formatMessage({ id: "COMMON.ACTION.TITULO.ALERTA" }), err);
    }).finally(() => { setLoading(false); });
  }

  async function actualizarUsuario(usuarios) {

    setLoading(true);
    const { id, username, email, password, Activo, avatar } = usuarios;

    const formData = new FormData();
    formData.append("image", imagenProfile);
    formData.append("id", id);
    formData.append("name", isNotEmpty(username) ? username.toUpperCase() : "");
    formData.append("email", isNotEmpty(email) ? email.toUpperCase() : "");
    formData.append("password", password);
    formData.append("Activo", Activo);
    formData.append("avatar", avatar);

    await actualizar(formData).then(response => { //response: Sale 1 como resultado
      handleSuccessMessages("Información", intl.formatMessage({ id: "COMMON.ACTION.MENSAJE.ACTUALIZADO" }));
    }).catch(err => {
      handleErrorMessages(intl.formatMessage({ id: "COMMON.ACTION.TITULO.ALERTA" }), err);
    }).finally(() => { setLoading(false); });
  }

  useEffect(() => {
    obtenerRegistro();
  }, []);


  return (
    <>
      <ContentBox className="analytics">
        <Grid container direction="column" sx={{ overflowX: "hidden" }}>

          <Grid container spacing={3} >
            {/* PROFILE CARD */}
            <Grid size={{ md: 3, xs: 12 }}>
              <ProfileCard
                user={user}
                setImagenProfile={setImagenProfile}
                imagenProfile={imagenProfile}
                dataFileBase64={dataFileBase64}
              />
            </Grid>

            {/* SETTINGS CARD */}
            <Grid size={{ md: 9, xs: 12 }}>
              <SettingsCard
                dataRowEditNew={dataRowEditNew}
                actualizarUsuario={actualizarUsuario}
                titulo={titulo}
              // accessButton={accessButton}
              />
            </Grid>
          </Grid>

        </Grid>
      </ContentBox>
    </>
  );
}
export default injectIntl(WithLoandingPanel(ProfileIndexPage));