import { useRoutes } from "react-router-dom";
import CssBaseline from "@mui/material/CssBaseline";
// ROOT THEME PROVIDER
import { MatxTheme } from "./components";
// ALL CONTEXTS
import SettingsProvider from "./contexts/SettingsContext";
import { AuthProvider } from "./contexts/JWTAuthContext";
// ROUTES
import routes from "./routes";
// FAKE SERVER
import "../__api__";
//IDIOMA
import { IntlProvider } from "react-intl";
import messages from "./i18n/messages/es.json";
let locale = "es";
//PARA LAS NOTIFICACIONES
import { ToastContainer } from 'react-toastify';
// import 'react-toastify/dist/ReactToastify.css';
//jorge
import 'devextreme/dist/css/dx.common.css';
import './themes/generated/theme.base.css';
import './themes/generated/theme.additional.css';
import "./utils/custom_v1.scss";

export default function App() {
  const content = useRoutes(routes);

  return (
    <IntlProvider locale={locale} messages={messages}>
      <SettingsProvider>
        <ToastContainer />
        <AuthProvider>
          <MatxTheme>
            <CssBaseline />
            {content}
          </MatxTheme>
        </AuthProvider>
      </SettingsProvider>
    </IntlProvider>
  );
}
