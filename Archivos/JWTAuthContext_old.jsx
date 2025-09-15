import { createContext, useEffect, useReducer } from "react";
import { jwtDecode } from "jwt-decode";
import axios from "axios";
// GLOBAL CUSTOM COMPONENTS
import Loading from "app/components/MatxLoading";
import { handleErrorMessages, toastSuccess, handleInfoMessages, } from "../components/notify-messages";
import { authJWTConfig } from "app/config";

// axios.create({
//   baseURL: authJWTConfig.domain
// });


const initialState = {
  user: null,
  isInitialized: false,
  isAuthenticated: false
};

const URL = authJWTConfig.domain;

//jorge
const isValidToken = (accessToken) => {
  if (accessToken == "null" || !accessToken) return false;
  // if (!accessToken) return false;
  const decodedToken = jwtDecode(accessToken);
  // const currentTime = Date.now() / 1000;
  // return decodedToken.exp > currentTime;

  return decodedToken?.id ? true : false;
};

const setSession = async (accessToken) => {
  try {
    if (accessToken) {
      localStorage.setItem("accessToken", accessToken);
      axios.defaults.headers.common.Authorization = `Bearer ${accessToken}`;
      const isIdUsuario = localStorage.getItem("IdUsuario");
      await axios.post(`${URL}/api/usuario/obtener`, { id: isIdUsuario });
      // const { data } =
    } else {
      localStorage.removeItem("accessToken");
      delete axios.defaults.headers.common.Authorization;
    }
  } catch (error) {
    console.log('%c [test]-46', 'font-size:13px; background:pink; color:#bf2c9f;', "Session Cerrada")
    localStorage.setItem("accessToken", null);
    dispatch({ type: "LOGOUT" });
  }

};


const reducer = (state, action) => {
  switch (action.type) {
    case "INIT": {
      const { isAuthenticated, user, perfil } = action.payload;
      return { ...state, user, perfil, isAuthenticated, isInitialized: true };
    }
    case "LOGIN": {
      const { user, perfil } = action.payload;
      return { ...state, user, perfil, isAuthenticated: true };
    }
    case "LOGOUT": {
      return { ...state, isAuthenticated: false, user: null };
    }
    case "REGISTER": {
      const { user } = action.payload;
      return { ...state, isAuthenticated: true, user };
    }
    default: {
      return state;
    }
  }
};

const AuthContext = createContext({
  ...initialState,
  method: "JWT"
});

export const AuthProvider = ({ children }) => {
  const [state, dispatch] = useReducer(reducer, initialState);

  const login = async (email, password) => {
    try {
      // Configuración de headers para la petición
      const config = {
        headers: {
          'Accept': 'application/json',
          'Content-Type': 'application/json'
        }
      };

      const response = await axios.post(
        `${URL}/api/login`,
        {
          email,
          password,
        },
        config
      );

      if (response.data.status == 422) {
        handleInfoMessages("Error", response.data.message);
      } else {
        const { token, user, perfil } = response.data;
        localStorage.setItem("IdUsuario", user.id);
        setSession(token);

        // Configurar el header de Authorization para futuras peticiones
        axios.defaults.headers.common['Authorization'] = `Bearer ${token}`;

        dispatch({
          type: "LOGIN",
          payload: {
            user,
            perfil: perfil[0] || false
          }
        });
      }
    } catch (err) {
      console.error('Error en login:', err);
      // Manejo de errores específicos
      if (err.response) {
        if (err.response.status === 401) {
          handleInfoMessages("Error", "Credenciales incorrectas");
        } else {
          handleInfoMessages("Error", "Ocurrió un error en el servidor");
        }
      } else {
        handleInfoMessages("Error", "Error de conexión");
      }
    }
  };



  const validar_perfil = async (id_perfil, id_rol) => {
    try {
      // Configuración de headers para la petición
      const config = {
        headers: {
          'Accept': 'application/json',
          'Content-Type': 'application/json'
        }
      };
      const response = await axios.post(`${URL}/api/perfil/validar_perfil`, { id_perfil, id_rol, }, config);
      if (response.data.status == 422) {
        handleInfoMessages("Error", response.data.message);
      } else {
        const { user, perfil } = response.data;

        dispatch({
          type: "LOGIN",
          payload: {
            user,
            perfil: perfil[0] || false
          }
        });
      }
    } catch (err) {
      console.error('Error en login:', err);
      handleInfoMessages("Error", err);
    }
  };


  const register = async (email, username, password) => {
    const { data } = await axios.post("/api/auth/register", { email, username, password });
    const { accessToken, user } = data;

    setSession(accessToken);
    dispatch({ type: "REGISTER", payload: { user } });
  };

  const logout = () => {
    setSession(null);
    dispatch({ type: "LOGOUT" });
  };

  useEffect(() => {
    (async () => {
      try {
        const accessToken = window.localStorage.getItem("accessToken");

        if (accessToken && isValidToken(accessToken)) {
          setSession(accessToken);
          const response = await axios.post(`${URL}/api/perfil/validar_conexion`);
          const { user, perfil } = response.data;

          dispatch({
            type: "INIT",
            payload: { isAuthenticated: true, user, perfil: perfil[0] || false }
          });
        } else {
          dispatch({
            type: "INIT",
            payload: { isAuthenticated: false, user: null, perfil: [] || false }
          });
        }
      } catch (err) {
        // window.location.href = '/session/signin';
        window.location.href = '/';
        console.log(err);
        logout()

        // dispatch({
        //   type: "INIT",
        //   payload: { isAuthenticated: false, user: null }
        // });
      }
    })();
  }, []);

  if (!state.isInitialized) return <Loading />;

  return (
    <AuthContext.Provider value={{ ...state, method: "JWT", login, logout, register ,validar_perfil}}>
      {children}
    </AuthContext.Provider>
  );
};

export default AuthContext;
