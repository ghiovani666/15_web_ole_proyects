// https://matx-react-pro.vercel.app/material/icons
const navigations = [
  {
    name: "Productos",
    icon: "layers",
    path: "/producto/index",
    id_menu: 15,
  },
  {
    name: "Categorias Populares",
    icon: "card_membership",
    path: "/popular/index",
    id_menu: 16,
  },
  {
    name: "Nuevas Ofertas",
    icon: "av_timer",
    path: "/ofertas/index",
    id_menu: 16,
  },

  // {
  //   name: "Promociones",
  //   icon: "brightness_auto",
  //   path: "/promocion/index",
  //   id_menu: 16,
  // },
  {
    name: "Envios x Peso",
    icon: "local_library",
    path: "/envios/index",
    id_menu: 16,
  },
  {
    name: "Categorias",
    icon: "more",
    path: "/categoria/index",
    id_menu: 15,
  },
  {
    name: "Ventas",
    icon: "store",
    id_menu: 4,
    children: [
      { name: "Pedidos", iconText: "SI", path: "/pedidos/index", id_menu: 16 },
      { name: "Facturas", iconText: "SI", path: "/facturas/index", id_menu: 16 },

    ]
  },
  {
    name: "Seguridad",
    icon: "security",
    id_menu: 5,
    children: [

      {
        name: "Personal",
        icon: "subdirectory_arrow_right",
        id_menu: 4,
        children: [
          { name: "Clientes", iconText: "SI", path: "/clientes/index", id_menu: 15, },
          { name: "Empleados", iconText: "SI", path: "/empleados/index", id_menu: 16 },
          { name: "Vendedor", iconText: "SI", path: "/vendedor/index", id_menu: 17 },

          { name: "Usuarios", iconText: "SI", path: "/usuarios/index", id_menu: 20 },
        ]
      },

      {
        name: "Accesos",
        icon: "subdirectory_arrow_right",
        id_menu: 4,
        children: [
          { name: "Perfil", iconText: "SI", path: "/perfiles/index", id_menu: 21 },
          { name: "Roles", iconText: "SI", path: "/roles/index", id_menu: 22 },
        ]
      },

    ]
  },

  {
    name: "Configuraciones",
    icon: "settings",
    id_menu: 4,
    children: [
      { name: "Banners", iconText: "SI", path: "/slider/index", id_menu: 16 },
      { name: "Dirección Web", iconText: "SI", path: "/footer/index", id_menu: 15, },
      { name: "¿Quienes somos?", iconText: "SI", path: "/about/index", id_menu: 15, },
    ]
  },




];

export default navigations;
