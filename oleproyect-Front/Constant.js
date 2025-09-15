// constants.js

/**
 * Configuración de constantes globales de la aplicación
 * 
 * @example
 * import AppConstants from './constants';
 * console.log(AppConstants.AppName); // "Agrovet Latina"
 */
class AppConstants {
  // Información de la aplicación
  static AppName = "Capre";
  static AppVersion = "V.4.3";
  static UrlLogos = "../assets/logos/logo_capre.svg";

  // Configuración de temas (ejemplo)
  static DefaultTheme = {
    primaryColor: "#2c7d3f",
    secondaryColor: "#3aa655"
  };
}

export default AppConstants;