export function getButtonPermissions(arrayPermisos) {

  // Paginas - Programacion:12, Carguio: 13, Diseno: 14

  // let cambiarContrato =  arrayPermisos.filter(x => x.TipoObjeto === "B" && x.Objeto == "CAMBIAR CONTRATO").length > 0 : true;
  let editar = arrayPermisos.includes(23) ? true : false; //EDITAR
  let eliminar = arrayPermisos.includes(24) ? true : false; //ELIMINAR
  let buscar = arrayPermisos.includes(25) ? true : false; //BUSCAR
  let exportar = arrayPermisos.includes(26) ? true : false; //EXPORTAR
  let actualizar = arrayPermisos.includes(27) ? true : false; //ACTUALIZAR, es para casos espe.ciales
  let crear = arrayPermisos.includes(28) ? true : false; //ACTUALIZAR
  let agregar_material = arrayPermisos.includes(29) ? true : false; //AGREGAR MATERIAL
  let agregar_perfil = arrayPermisos.includes(30) ? true : false; //OPCION PERFIL
  let agregar_rol = arrayPermisos.includes(31) ? true : false; //OPCION ROL
  let agregar_permiso = arrayPermisos.includes(32) ? true : false; //OPCION PERMISO MENU
  let link_carguio = arrayPermisos.includes(33) ? true : false; //IR CARGUIO

  return {
    editar
    , eliminar
    , buscar
    , exportar
    , actualizar
    , link_carguio
    , agregar_material
    , agregar_perfil
    , agregar_rol
    , agregar_permiso
    , crear
  }
}

const useAccesosObjetos = ({
  perfil,
  id_menu = 0
}) => {

  let listMenus = perfil.menu_objetos.split('-')
  let arrasys = []
  let array = null;
  listMenus.forEach((element, index) => {
    arrasys[index] = parseInt(element.slice(1, element.indexOf("_")))
    if (arrasys[index] == id_menu) {
      let elementSinBarras = element.replace(/[.*+?^${}()|[\]\\]/g, '')
      let listObjetos = elementSinBarras.split('_')[1];
      array = listObjetos.split(",").map(Number);
    }
  });

  // accessButton
  return { accessButton: array != null ? getButtonPermissions(array) : [] };
}

export default useAccesosObjetos;