import React, { useEffect, useState } from "react";
import { useIntl, injectIntl } from "react-intl";
import { NavLink, useNavigate } from "react-router-dom";
import { Formik } from "formik";
import * as Yup from "yup";

import Card from "@mui/material/Card";
import Box from "@mui/material/Box";
import Checkbox from "@mui/material/Checkbox";
import TextField from "@mui/material/TextField";
import Grid from "@mui/material/Grid2";
import styled from "@mui/material/styles/styled";
import useTheme from "@mui/material/styles/useTheme";
import LoadingButton from "@mui/lab/LoadingButton";
import MenuItem from '@mui/material/MenuItem';
import useAuth from "app/hooks/useAuth";
import { Paragraph } from "app/components/Typography";

import { obtener_lista as obtener_perfiles, } from "../../../api/perfiles.api";
import { obtener_lista as obtener_roles, } from "../../../api/roles.api";
import { WithLoandingPanel } from "../../../utils/withLoandingPanel";
import AppConstants from "../../../../../Constant";
import { handleInfoMessages, toastInfo } from "../../../components/notify-messages";

// STYLED COMPONENTS
const FlexBox = styled(Box)(() => ({
  display: "flex"
}));

const ContentBox = styled("div")(() => ({
  height: "100%",
  padding: "32px",
  position: "relative",
  background: "rgba(0, 0, 0, 0.01)"
}));

const StyledRoot = styled("div")(() => ({
  display: "flex",
  alignItems: "center",
  justifyContent: "center",
  backgroundColor: "#1A2038",
  minHeight: "100% !important",
  "& .card": {
    maxWidth: 650,
    minHeight: "unset",
    margin: "1rem",
    display: "flex",
    borderRadius: 12,
    alignItems: "center"
  },

  ".img-wrapper": {
    height: "100%",
    minWidth: 320,
    display: "flex",
    padding: "2rem",
    alignItems: "center",
    justifyContent: "center"
  }
}));

// initial login credentials
const initialValues = {
  // email: "admin@gmail.com",
  // password: "123456789",
  email: "",
  password: "",
  remember: true
};

// form field validation schema
const validationSchema = Yup.object().shape({
  password: Yup.string()
    .min(6, "Password must be 6 character length")
    .required("Password is required!"),
  email: Yup.string().email("Invalid Email address").required("Email is required!")
});
const JwtLogin = props => {
  const { setLoading } = props;
  const intl = useIntl();
  const theme = useTheme();
  const navigate = useNavigate();
  const [listarDatosPerfiles, setListarDatosPerfiles] = useState([]);
  const [listarDatosRoles, setListarDatosRoles] = useState([]);
  const [idPerfils, setIdPerfils] = useState(0);

  const [idEmail, setEmail] = useState(0);
  const [idPassword, setPassword] = useState(0);
  const [countInfo, setCountInfo] = useState(0);

  const { login, user, perfil, logout } = useAuth();
  console.log('%c [test]-1', 'font-size:13px; background:pink; color:#bf2c9f;', perfil)
  console.log('%c [test]-2', 'font-size:13px; background:pink; color:#bf2c9f;', user)

  const handleFormSubmit = async (values) => {
    try {
      setLoading(true);
      setEmail(values.email);
      setPassword(values.password);
      await login(values.email, values.password, 1, 0, 0).finally(() => { setLoading(false); });//1: Ingreso de solo id_usuario
    } catch (e) {
      console.error(e);
    }
  };


  async function listarPerfiles() {
    setLoading(true);
    let listaPerfiles = await obtener_perfiles({ id_usuario: user.id }).finally(() => { setLoading(false); });
    console.log('%c [test]-108', 'font-size:13px; background:pink; color:#bf2c9f;', listaPerfiles)
    setListarDatosPerfiles(listaPerfiles)
  }

  async function listarRoles(id_perfil) {
    setLoading(true);
    let listaRoles = await obtener_roles({ id_perfil: id_perfil }).finally(() => { setLoading(false); });
    setListarDatosRoles(listaRoles)
  }

  const onChangePerfil = (event) => {
    setIdPerfils(event.target.value)
    listarRoles(event.target.value)
  }

  const onChangeRoles = async (event) => {
    try {
      setLoading(true);
      await login(idEmail, idPassword, 2, idPerfils, event.target.value).finally(() => { setLoading(false); });//2 : Ingreso de roles y perfiles
      navigate("/");
    } catch (e) {
      console.error(e);
    }
  }


  useEffect(() => {

    setCountInfo((prev) => prev + 1);
    if (perfil === false) {//1. Aqui se valida si tiene algun  perfil asignado, si es falso no lo tiene en caso contrario ingresea
      //Si es cero entonces es multiplo de 2
      (countInfo % 2) === 0 ? toastInfo(intl.formatMessage({ id: "SEGURIDAD.USUARIOS.FALTA.PERFIL_ASIGNADO" })) : null;
      logout()
    } else {
      //2. Cuando se sale de la pagina o se refresca, aqui se cierra y luego inicia
      if (typeof user?.count === "undefined") {
        logout()
      } else {
        //3. Si todo esta correcto, selecciona los combobox e ingresa (Cargando los Listbox)
        if (user && user.count > 1) {
          listarPerfiles();
        }
        //4. En caso que tenga 1 solo perfil y rol asignado el ingreso es directo
        if (user && user.count == 1) {
          navigate("/dashboard/default");
        }
      }
    }

  }, [user]);


  return (
    <StyledRoot>
      <Card className="card idRef6545">
        <Grid container>
          <Grid size={{ sm: 6, xs: 12 }}>
            <div className="img-wrapper idRef8445">
              <img src={AppConstants.UrlLogos} width="50%" alt="" />
              <label >{AppConstants.AppVersion}</label>
            </div>
          </Grid>
          {
            !user && (
              <Grid size={{ sm: 6, xs: 12 }}>
                <ContentBox>
                  <Formik
                    onSubmit={handleFormSubmit}
                    initialValues={initialValues}
                    validationSchema={validationSchema}>
                    {({
                      values,
                      errors,
                      touched,
                      isSubmitting,
                      handleChange,
                      handleBlur,
                      handleSubmit
                    }) => (
                      <form onSubmit={handleSubmit}>
                        <TextField
                          fullWidth
                          size="small"
                          type="email"
                          name="email"
                          label="Email"
                          variant="outlined"
                          onBlur={handleBlur}
                          value={values.email}
                          onChange={handleChange}
                          helperText={touched.email && errors.email}
                          error={Boolean(errors.email && touched.email)}
                          sx={{ mb: 3 }}
                        />

                        <TextField
                          fullWidth
                          size="small"
                          name="password"
                          type="password"
                          label="Password"
                          variant="outlined"
                          onBlur={handleBlur}
                          value={values.password}
                          onChange={handleChange}
                          helperText={touched.password && errors.password}
                          error={Boolean(errors.password && touched.password)}
                          sx={{ mb: 1.5 }}
                        />

                        <FlexBox justifyContent="space-between">
                          <FlexBox gap={1}>
                            <Checkbox
                              size="small"
                              name="remember"
                              onChange={handleChange}
                              checked={values.remember}
                              sx={{ padding: 0 }}
                            />
                            <Paragraph>Remember Me</Paragraph>
                          </FlexBox>
                        </FlexBox>
                        <LoadingButton
                          type="submit"
                          color="primary"
                          loading={isSubmitting}
                          variant="contained"
                          sx={{ my: 2 }}>
                          Login
                        </LoadingButton>

                      </form>
                    )}
                  </Formik>
                </ContentBox>
              </Grid>)
          }
          {
            user && (
              <Grid size={{ sm: 6, xs: 12 }} className="idRef6545222">
                <ContentBox>
                  <Formik

                    initialValues={initialValues}
                    validationSchema={validationSchema}>
                    {() => (
                      <form >
                        <TextField
                          fullWidth
                          size="small"
                          type="text"
                          name="perfil"
                          variant="outlined"
                          onChange={onChangePerfil}
                          sx={{ mb: 3 }}
                          select
                          label="Select"
                        >

                          {listarDatosPerfiles.map((option) => (
                            <MenuItem key={option.id_perfil} value={option.id_perfil}>
                              {option.nombre}
                            </MenuItem>
                          ))}
                        </TextField>

                        <TextField
                          fullWidth
                          size="small"
                          type="text"
                          name="roles"
                          variant="outlined"
                          onChange={onChangeRoles}

                          sx={{ mb: 1.5 }}
                          select
                          label="Select"
                        >
                          {listarDatosRoles.map((option) => (
                            <MenuItem key={option.id_roles} value={option.id_roles}>
                              {option.nombre}
                            </MenuItem>
                          ))}
                        </TextField>

                      </form>
                    )}
                  </Formik>
                </ContentBox>
              </Grid>
            )
          }


        </Grid>
      </Card>
    </StyledRoot>
  );
}

export default injectIntl(WithLoandingPanel(JwtLogin));