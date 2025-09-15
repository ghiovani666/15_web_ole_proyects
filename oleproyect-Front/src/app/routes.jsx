import { lazy } from "react";
import { Navigate } from "react-router-dom";

import AuthGuard from "./auth/AuthGuard";
import { authRoles } from "./auth/authRoles";

import Loadable from "./components/Loadable";
import MatxLayout from "./components/MatxLayout/MatxLayout";
import sessionRoutes from "./views/sessions/session-routes";
import materialRoutes from "app/views/material-kit/MaterialRoutes";

// E-CHART PAGE
const AppEchart = Loadable(lazy(() => import("app/views/charts/echarts/AppEchart")));
// DASHBOARD PAGE
const Analytics = Loadable(lazy(() => import("app/views/dashboard/Analytics")));

// jorge <Inicio de actividades>
const ClientesIndexPage = Loadable(lazy(() => import("app/views/clientes/ClientesIndexPage")));
const EmpleadosIndexPage = Loadable(lazy(() => import("app/views/empleados/EmpleadosIndexPage")));
const VendedorIndexPage = Loadable(lazy(() => import("app/views/vendedor/VendedorIndexPage")));

const PerfilesIndexPage = Loadable(lazy(() => import("app/views/perfiles/PerfilesIndexPage")));
const RolesIndexPage = Loadable(lazy(() => import("app/views/roles/RolesIndexPage")));
const UsuarioIndexPage = Loadable(lazy(() => import("app/views/usuarios/UsuarioIndexPage")));
const ProfileIndexPage = Loadable(lazy(() => import("app/views/profile/ProfileIndexPage")));

const ProductoIndexPage = Loadable(lazy(() => import("app/views/producto/ProductoIndexPage")));
const FooterIndexPage = Loadable(lazy(() => import("app/views/web/footer/FooterIndexPage")));
const SliderIndexPage = Loadable(lazy(() => import("app/views/web/slider/SliderIndexPage")));
// const MasVendidosIndexPage = Loadable(lazy(() => import("app/views/web/masvendidos/MasVendidosIndexPage")));
const AboutIndexPage = Loadable(lazy(() => import("app/views/web/about/AboutIndexPage")));

const PedidosIndexPage = Loadable(lazy(() => import("app/views/ventas/pedidos/PedidosIndexPage")));
const FacturasIndexPage = Loadable(lazy(() => import("app/views/ventas/facturas/FacturasIndexPage")));
const CategoriaIndexPage = Loadable(lazy(() => import("app/views/categoria/CategoriaIndexPage")));

const PromocionIndexPage = Loadable(lazy(() => import("app/views/promocion/PromocionIndexPage")));
const OfertaDelDiaIndexPage = Loadable(lazy(() => import("app/views/ofertas/OfertaDelDiaIndexPage")));
const EnviosIndexPage = Loadable(lazy(() => import("app/views/envios/EnviosIndexPage")));
const PopularIndexPage = Loadable(lazy(() => import("app/views/web/popular_categoria/PopularIndexPage")));


const routes = [
  { path: "/", element: <Navigate to="dashboard/default" /> },
  {
    element: (
      <AuthGuard>
        <MatxLayout />
      </AuthGuard>
    ),
    children: [
      ...materialRoutes,

      // jorge <Inicio de actividades>
      { path: "/clientes/index", element: <ClientesIndexPage />, auth: authRoles.admin },
      { path: "/empleados/index", element: <EmpleadosIndexPage />, auth: authRoles.admin },
      { path: "/vendedor/index", element: <VendedorIndexPage />, auth: authRoles.admin },

      { path: "/usuarios/index", element: <UsuarioIndexPage />, auth: authRoles.admin },
      { path: "/perfiles/index", element: <PerfilesIndexPage />, auth: authRoles.admin },
      { path: "/roles/index", element: <RolesIndexPage />, auth: authRoles.admin },
      { path: "/profile/index", element: <ProfileIndexPage />, auth: authRoles.admin },

      { path: "/producto/index", element: <ProductoIndexPage />, auth: authRoles.admin },
      { path: "/footer/index", element: <FooterIndexPage />, auth: authRoles.admin },
      { path: "/slider/index", element: <SliderIndexPage />, auth: authRoles.admin },
      // { path: "/masvendidos/index", element: <MasVendidosIndexPage />, auth: authRoles.admin },
      { path: "/about/index", element: <AboutIndexPage />, auth: authRoles.admin },

      { path: "/pedidos/index", element: <PedidosIndexPage />, auth: authRoles.admin },
      { path: "/facturas/index", element: <FacturasIndexPage />, auth: authRoles.admin },
      { path: "/categoria/index", element: <CategoriaIndexPage />, auth: authRoles.admin },

      { path: "/promocion/index", element: <PromocionIndexPage />, auth: authRoles.admin },
      { path: "/ofertas/index", element: <OfertaDelDiaIndexPage />, auth: authRoles.admin },
      { path: "/envios/index", element: <EnviosIndexPage />, auth: authRoles.admin },
      { path: "/popular/index", element: <PopularIndexPage />, auth: authRoles.admin },

      // dashboard route -about
      { path: "/dashboard/default", element: <Analytics />, auth: authRoles.admin },
      { path: "/charts/echarts", element: <AppEchart />, auth: authRoles.editor }
    ]
  },

  // session pages route
  ...sessionRoutes
];

export default routes;
