import { createContext, useEffect, useReducer, useCallback } from "react";
import { jwtDecode } from "jwt-decode";
import axios from "axios"; // Importa axios
// GLOBAL CUSTOM COMPONENTS
import Loading from "app/components/MatxLoading";
import { handleErrorMessages, toastSuccess, handleInfoMessages } from "../components/notify-messages";
import { authJWTConfig } from "app/config";

// Configuración inicial
const initialState = {
  user: null,
  perfil: null,
  isInitialized: false,
  isAuthenticated: false
};

const API_URL = authJWTConfig.domain+"/api";

// Crea una instancia de Axios para toda la aplicación que maneje interceptores
export  const apiClient = axios.create({
  baseURL: API_URL,
  headers: {
    'Content-Type': 'application/json',
    'Accept': 'application/json',
  }
  // No necesitamos withCredentials: true aquí ni en llamadas individuales
  // para un esquema de autenticación JWT puro, ya que no se basa en cookies de sesión.
});

// Interceptor para añadir el JWT a cada solicitud saliente
apiClient.interceptors.request.use(
  (config) => {
    const token = localStorage.getItem("accessToken");
    if (token) {
      config.headers.Authorization = `Bearer ${token}`;
    }
    return config;
  },
  (error) => {
    return Promise.reject(error);
  }
);

// Interceptor para manejar respuestas 401/403 (Token inválido o expirado)
apiClient.interceptors.response.use(
  (response) => response,
  (error) => {
    // Si la respuesta es 401 (No autorizado) o 403 (Prohibido)
    if (error.response && (error.response.status === 401 || error.response.status === 403)) {
      console.warn("Token expirado o inválido. Limpiando sesión y redirigiendo a login.");
      localStorage.removeItem("accessToken"); // Elimina el token del almacenamiento local
      delete apiClient.defaults.headers.common.Authorization; // Limpia el header por defecto
      // Opcional: limpiar localStorage/sessionStorage si hay datos de usuario persistentes
      // localStorage.clear();
      // sessionStorage.clear();
      window.location.href = '/admin/session/signin'; // Redirige al usuario a la página de login
    }
    return Promise.reject(error);
  }
);

//===================   FORMADATA: PARA ENVIOS DE IMAGENES ================================
// Nueva instancia para FormData (archivos)
export const apiFormDataClient = axios.create({
  baseURL: API_URL,
  headers: {
    'Content-Type': 'multipart/form-data',
    'Accept': 'application/json',
  }
});

// Aplica los mismos interceptores a la nueva instancia
apiFormDataClient.interceptors.request.use(
  (config) => {
    const token = localStorage.getItem("accessToken");
    if (token) {
      config.headers.Authorization = `Bearer ${token}`;
    }
    return config;
  },
  (error) => {
    return Promise.reject(error);
  }
);

apiFormDataClient.interceptors.response.use(
  (response) => response,
  (error) => {
    if (error.response && (error.response.status === 401 || error.response.status === 403)) {
      localStorage.removeItem("accessToken");
      window.location.href = '/admin/session/signin';
    }
    return Promise.reject(error);
  }
);
//=================================================================================

// Helpers
const isValidToken = (accessToken) => {
  if (!accessToken || accessToken === "null") return false;

  try {
    const decodedToken = jwtDecode(accessToken);
    const currentTime = Date.now() / 1000; // Tiempo actual en segundos

    // Comprueba si el token tiene una ID y si no ha expirado
    return !!decodedToken?.id && decodedToken.exp > currentTime;
  } catch (error) {
    console.error("Error decoding token or token expired:", error);
    return false;
  }
};

const AuthContext = createContext({
  ...initialState,
  method: "JWT",
  login: () => { },
  logout: () => { },
  register: () => { },
  validar_perfil: () => { }
});

const reducer = (state, action) => {
  switch (action.type) {
    case "INIT": {
      const { isAuthenticated, user, perfil } = action.payload;
      return { ...state, user, perfil, isAuthenticated, isInitialized: true };
    }
    case "LOGIN":
    case "VALIDATE_PROFILE": {
      const { user, perfil } = action.payload;
      return { ...state, user, perfil, isAuthenticated: true };
    }
    case "LOGOUT": {
      return { ...state, isAuthenticated: false, user: null, perfil: null };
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

const AuthProvider = ({ children }) => {
  const [state, dispatch] = useReducer(reducer, initialState);

  // Manejo de sesión
  const setSession = useCallback(async (accessToken) => {
    try {
      if (accessToken) {
        localStorage.setItem("accessToken", accessToken);
        // Axios interceptor ya manejará esto si usas apiClient globalmente
        // axios.defaults.headers.common.Authorization = `Bearer ${accessToken}`;

        const userId = localStorage.getItem("IdUsuario");
        if (userId) {
          //valida la conexion
          // Usa apiClient aquí
          await apiClient.post(`/usuario/obtener`, { id: userId });
        }
      } else {
        localStorage.removeItem("accessToken");
        // Axios interceptor ya manejará esto si usas apiClient globalmente
        // delete axios.defaults.headers.common.Authorization;
        // cleanEverythingAndReload() // Comentado: el interceptor 401/403 debería manejar la limpieza principal
      }
    } catch (error) {
      console.error("Error setting session:", error);
      localStorage.removeItem("accessToken");
      // cleanEverythingAndReload() // Comentado: el interceptor 401/403 debería manejar la limpieza principal
      dispatch({ type: "LOGOUT" });
      // Aquí, si el error es de autenticación, el interceptor ya redirigiría.
      // Si es otro tipo de error, puedes manejarlo específicamente.
    }
  }, []);

  // Función cleanEverythingAndReload se mantiene, pero su llamada directa se reduce
  function cleanEverythingAndReload() {
    // Limpiar localStorage y sessionStorage
    localStorage.clear();
    sessionStorage.clear();

    // Limpiar cookies accesibles desde JS (para el dominio y path actual)
    document.cookie.split(";").forEach((cookie) => {
      const name = cookie.split("=")[0].trim();
      document.cookie = name + "=;expires=Thu, 01 Jan 1970 00:00:01 GMT;path=/";
    });

    // Recargar sin caché
    window.location.replace(window.location.pathname + "?cachebust=" + Date.now());
  }


  const logout = useCallback(() => {
    setSession(null);
    dispatch({ type: "LOGOUT" });
    // Si quieres forzar una limpieza completa al logout (no solo por token expirado)
    // cleanEverythingAndReload();
    window.location.href = '/admin/session/signin'; // O a la ruta deseada después de logout
  }, [setSession]);

  // Acciones de autenticación
  const login = async (email, password) => {
    try {
      // Usa apiClient para la llamada de login
      const response = await apiClient.post(`/login`, { email, password });
      if (response.data.status === 422) {
        handleInfoMessages("Error", response.data.message);
        return;
      }

      const { token, user, perfil } = response.data;
      localStorage.setItem("IdUsuario", user.id);
      await setSession(token);

      dispatch({
        type: "LOGIN",
        payload: {
          user,
          perfil: perfil?.[0] || null
        }
      });
    } catch (err) {
      console.error('Login error:', err);
      // El interceptor puede ya haber manejado el 401/403 y redirigido.
      // Aquí manejas otros errores de login, como credenciales incorrectas.
      const errorMessage = err.response?.status === 401
        ? "Credenciales incorrectas"
        : err.response
          ? "Error en el servidor"
          : "Error de conexión";
      handleInfoMessages("Error", errorMessage);
    }
  };

  const validar_perfil = async (id_perfil, id_rol) => {
    try {
      // Usa apiClient aquí
      const response = await apiClient.post(`/perfil/validar_perfil`,{ id_perfil, id_rol });
      if (response.data.status === 422) {
        handleInfoMessages("Error", response.data.message);
        return;
      }

      const { user, perfil } = response.data;
      dispatch({
        type: "VALIDATE_PROFILE",
        payload: {
          user,
          perfil: perfil?.[0] || null
        }
      });
    } catch (err) {
      console.error('Profile validation error:', err);
      handleInfoMessages("Error", err.response?.data?.message || "Error validando perfil");
    }
  };

  const register = async (email, username, password) => {
    try {
      // Usa apiClient aquí
      const { data } = await apiClient.post("/auth/register", { email, username, password });
      const { accessToken, user } = data;

      await setSession(accessToken);
      dispatch({ type: "REGISTER", payload: { user } });
    } catch (err) {
      console.error('Registration error:', err);
      throw err;
    }
  };

  // Inicialización
  useEffect(() => {
    const initializeAuth = async () => {
      try {
        const accessToken = localStorage.getItem("accessToken");

        if (accessToken && isValidToken(accessToken)) {
          await setSession(accessToken);
          // Usa apiClient aquí para la validación de conexión
          const response = await apiClient.post(`/perfil/validar_conexion`);
          const { user, perfil } = response.data;

          dispatch({
            type: "INIT",
            payload: {
              isAuthenticated: true,
              user,
              perfil: perfil?.[0] || null
            }
          });
        } else {
          dispatch({
            type: "INIT",
            payload: {
              isAuthenticated: false,
              user: null,
              perfil: null
            }
          });
        }
      } catch (err) {
        console.error("Initialization error:", err);
        // El interceptor 401/403 ya debería manejar esto y redirigir
        // Si no es un 401/403, puedes decidir si quieres logout o solo un mensaje
        logout();
        window.location.href = '/'; // Redirige a la raíz si hay un error de inicialización
      }
    };

    initializeAuth();
  }, [setSession, logout]);

  if (!state.isInitialized) return <Loading />;

  return (
    <AuthContext.Provider
      value={{
        ...state,
        method: "JWT",
        login,
        logout,
        register,
        validar_perfil
      }}
    >
      {children}
    </AuthContext.Provider>
  );
};

export default AuthContext;
export { AuthProvider };