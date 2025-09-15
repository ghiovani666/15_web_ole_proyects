import React, { useEffect, useState, useRef } from "react";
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

import { obtener_lista as obtener_perfiles } from "../../../api/perfiles.api";
import { obtener_lista as obtener_roles } from "../../../api/roles.api";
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
  
  // Estados mejorados para control de flujo
  const [formToShow, setFormToShow] = useState("login");
  const [isInitialized, setIsInitialized] = useState(false);
  const isProcessing = useRef(false);

  const { login, user, perfil, logout,validar_perfil } = useAuth();

  // Efecto para inicialización
  useEffect(() => {
    if (!isInitialized && user) {
      setIsInitialized(true);
      handleUserChange();
    }
  }, [user]);

  // Efecto principal para manejar cambios de usuario
  useEffect(() => {
    if (isInitialized) {
      handleUserChange();
    }
  }, [user, perfil]);

  const handleUserChange = async () => {
    if (isProcessing.current) return;
    
    // Caso 1: No hay usuario -> Mostrar login
    if (!user) {
      setFormToShow("login");
      return;
    }

    // Caso 2: Usuario sin perfil válido
    if (perfil === false) {
      isProcessing.current = true;
      setCountInfo(prev => prev + 1);
      (countInfo % 2) === 0 && toastInfo(intl.formatMessage({ id: "SEGURIDAD.USUARIOS.FALTA.PERFIL_ASIGNADO" }));
      await logout();
      setFormToShow("login");
      isProcessing.current = false;
      return;
    }

    // Caso 3: Datos de usuario incompletos
    if (typeof user?.count === "undefined") {
      isProcessing.current = true;
      await logout();
      setFormToShow("login");
      isProcessing.current = false;
      return;
    }

    // Caso 4: Usuario con múltiples perfiles
    if (user.count > 1) {
      isProcessing.current = true;
      try {
        await listarPerfiles();
        setFormToShow("profile");
      } finally {
        isProcessing.current = false;
      }
      return;
    }

    // Caso 5: Usuario con un solo perfil
    if (user.count === 1) {
      navigate("/dashboard/default");
    }
  };

  const handleFormSubmit = async values => {
    isProcessing.current = true;
    try {
      setLoading(true);
      setEmail(values.email);
      setPassword(values.password);
      await login(values.email, values.password);
      setIsInitialized(true);
    } catch (e) {
      console.error(e);
      setFormToShow("login");
    } finally {
      setLoading(false);
      isProcessing.current = false;
    }
  };

  async function listarPerfiles() {
    setLoading(true);
    try {
      const listaPerfiles = await obtener_perfiles({ id_usuario: user.id });
      setListarDatosPerfiles(listaPerfiles);
    } finally {
      setLoading(false);
    }
  }

  async function listarRoles(id_perfil) {
    setLoading(true);
    try {
      const listaRoles = await obtener_roles({ id_perfil: id_perfil });
      setListarDatosRoles(listaRoles);
    } finally {
      setLoading(false);
    }
  }

  const onChangePerfil = event => {
    setIdPerfils(event.target.value);
    listarRoles(event.target.value);
  };

  const onChangeRoles = async event => {
    const id_rol = event.target.value;
    isProcessing.current = true;
    try {
      setLoading(true);
      await validar_perfil(idPerfils, id_rol);
      navigate("/dashboard/default");
    } catch (e) {
      console.error(e);
    } finally {
      setLoading(false);
      isProcessing.current = false;
    }
  };

  return (
    <StyledRoot>
      <Card className="card">
        <Grid container>
          <Grid size={{ sm: 6, xs: 12 }}>
            <div className="img-wrapper">
              <img src={AppConstants.UrlLogos} width="50%" alt="" />
              <label>{AppConstants.AppVersion}</label>
            </div>
          </Grid>
          
          {/* Formulario de Login */}
          {formToShow === "login" && (
            <Grid size={{ sm: 6, xs: 12 }}>
              <ContentBox>
                <Formik
                  onSubmit={handleFormSubmit}
                  initialValues={initialValues}
                  validationSchema={validationSchema}
                >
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
                        sx={{ my: 2 }}
                      >
                        Login
                      </LoadingButton>
                    </form>
                  )}
                </Formik>
              </ContentBox>
            </Grid>
          )}

          {/* Formulario de Perfil/Rol */}
          {formToShow === "profile" && (
            <Grid size={{ sm: 6, xs: 12 }}>
              <ContentBox>
                <Formik initialValues={initialValues} validationSchema={validationSchema}>
                  {() => (
                    <form>
                      <TextField
                        fullWidth
                        size="small"
                        type="text"
                        name="perfil"
                        variant="outlined"
                        onChange={onChangePerfil}
                        sx={{ mb: 3 }}
                        select
                        label="Seleccionar Perfil"
                        value={idPerfils}
                      >
                        {listarDatosPerfiles.map(option => (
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
                        label="Seleccionar Rol"
                      >
                        {listarDatosRoles.map(option => (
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
          )}
        </Grid>
      </Card>
    </StyledRoot>
  );
};

export default injectIntl(WithLoandingPanel(JwtLogin));