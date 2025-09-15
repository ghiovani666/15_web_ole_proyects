<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BannerPopularController;
use App\Http\Controllers\Api\CalculoEnvioController;
use App\Http\Controllers\Api\ClientesController;
use App\Http\Controllers\Api\EmpleadosController;
use App\Http\Controllers\Api\PerfilesController;
use App\Http\Controllers\Api\RolesController;
use App\Http\Controllers\Api\TipoBombaController;
use App\Http\Controllers\Api\UnidadMedidaController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\VendedorController;
use App\Http\Controllers\Api\MaterialController;
use App\Http\Controllers\Api\ProgramacionController;
use App\Http\Controllers\Api\CarguioController;
use App\Http\Controllers\Api\CategoriaPopularController;
use App\Http\Controllers\Api\CostoEnvioController;
use App\Http\Controllers\Api\ProductoController;
use App\Http\Controllers\Api\ProductoCategoriaController;
use App\Http\Controllers\Api\ProductoCategoriaSubController;
use App\Http\Controllers\Api\PedidosController;

use App\Http\Controllers\Api\WebFooterController;
use App\Http\Controllers\Api\WebSliderController;
use App\Http\Controllers\Api\WebMasVendidoController;
use App\Http\Controllers\Api\WebAboutController;
use App\Http\Controllers\Api\FileController;
use App\Http\Controllers\Api\OfertaDelDiaController;
use App\Http\Controllers\Api\PrecioPesoController;
use App\Http\Controllers\Api\PromocionController;
use App\Http\Controllers\Api\UbigeoController;
use Carbon\Carbon;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/ 

// Ruta corregida para usar JWT
Route::middleware('auth:api')->get('/user', function (Request $request) {
    return auth()->user(); // Cambiado a auth() en lugar de $request->user()
});

    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login',    [AuthController::class, 'login']);

Route::group(['middleware' => ['auth:api']], function () {
    //Cuando se carga la pagina, valida de que siga conectado o entodo caso se redirecciona al login:Profile
    //await axios.post(`${API_URL}/api/usuario/obtener`, { id: userId }); - React
    Route::post('/perfil/validar_conexion',       [AuthController::class, 'validar_conexion']);
    Route::post('/perfil/validar_perfil',         [AuthController::class, 'validar_perfil']);

    //Clientes
    Route::get('/clientes/obtener',               [ClientesController::class, 'obtener']);
    Route::get('/clientes/listar',                [ClientesController::class, 'listar']);
    Route::post('/clientes/crear',                [ClientesController::class, 'crear']);
    Route::put('/clientes/actualizar',            [ClientesController::class, 'actualizar']);
    Route::delete('/clientes/eliminar',           [ClientesController::class, 'eliminar']);

    //Empleados
    Route::get('/empleados/obtener',              [EmpleadosController::class, 'obtener']);
    Route::get('/empleados/listar',               [EmpleadosController::class, 'listar']);
    Route::post('/empleados/crear',               [EmpleadosController::class, 'crear']);
    Route::put('/empleados/actualizar',           [EmpleadosController::class, 'actualizar']);
    Route::delete('/empleados/eliminar',          [EmpleadosController::class, 'eliminar']);

    //Perfiles
    Route::get('/perfiles/obtener',               [PerfilesController::class, 'obtener']);
    Route::get('/perfiles/listar',                [PerfilesController::class, 'listar']);
    Route::post('/perfiles/crear',                [PerfilesController::class, 'crear']);
    Route::put('/perfiles/actualizar',            [PerfilesController::class, 'actualizar']);
    Route::delete('/perfiles/eliminar',           [PerfilesController::class, 'eliminar']);

    Route::post('/perfiles/obtener_asignar',      [PerfilesController::class, 'obtener_asignar']);
    Route::get('/perfiles/obtener_lista',         [PerfilesController::class, 'obtener_lista']);
    Route::get('/perfiles/obtener_check',         [PerfilesController::class, 'obtener_check']);
    Route::delete('/perfiles/obtener_eliminar',   [PerfilesController::class, 'obtener_eliminar']);
    Route::delete('/perfiles/eliminar_multiple',  [PerfilesController::class, 'eliminar_multiple']);

    //Roles-1
    Route::get('/roles/obtener',                  [RolesController::class, 'obtener']);
    Route::get('/roles/listar',                   [RolesController::class, 'listar']);
    Route::post('/roles/crear',                   [RolesController::class, 'crear']);
    Route::put('/roles/actualizar',               [RolesController::class, 'actualizar']);
    Route::delete('/roles/eliminar',              [RolesController::class, 'eliminar']);
    Route::get('/roles/listar_treeview',          [RolesController::class, 'listar_treeview']);//treview
    
    Route::post('/roles/obtener_asignar',         [RolesController::class, 'obtener_asignar']);
    Route::get('/roles/obtener_lista',            [RolesController::class, 'obtener_lista']);
    Route::get('/roles/obtener_check',            [RolesController::class, 'obtener_check']);
    Route::delete('/roles/obtener_eliminar',      [RolesController::class, 'obtener_eliminar']);
    Route::delete('/roles/eliminar_multiple',     [RolesController::class, 'eliminar_multiple']);
    Route::post('/roles/agregar_permisos',        [RolesController::class, 'agregar_permisos']);
 
    //Usuarios
    Route::post('/usuario/obtener',               [UserController::class, 'obtener']);
    Route::get('/usuario/listar',                 [UserController::class, 'listar']);
    Route::post('/usuario/crear',                 [UserController::class, 'crear']);
    Route::post('/usuario/actualizar',            [UserController::class, 'actualizar']);
    Route::delete('/usuario/eliminar',            [UserController::class, 'eliminar']);

    //Vendedor
    Route::get('/vendedor/obtener',               [VendedorController::class, 'obtener']);
    Route::get('/vendedor/listar',                [VendedorController::class, 'listar']);
    Route::post('/vendedor/crear',                [VendedorController::class, 'crear']);
    Route::put('/vendedor/actualizar',            [VendedorController::class, 'actualizar']);
    Route::delete('/vendedor/eliminar',           [VendedorController::class, 'eliminar']);

    //Programacion
    Route::get('/programacion/obtener',                             [ProgramacionController::class, 'obtener']);
    Route::get('/programacion/listar',                              [ProgramacionController::class, 'listar']);
    Route::post('/programacion/crear',                              [ProgramacionController::class, 'crear']);
    Route::put('/programacion/actualizar',                          [ProgramacionController::class, 'actualizar']);
    Route::delete('/programacion/eliminar',                         [ProgramacionController::class, 'eliminar']);
    Route::post('/programacion/descargar_reporte',                  [ProgramacionController::class, 'descargar_reporte']);
    Route::get('/programacion/listar_filtrar',                      [ProgramacionController::class, 'listar_filtrar']);
    Route::get('/programacion/descargar_reporte_programacion',      [ProgramacionController::class, 'descargar_reporte_programacion']);

     
     //Productos
    Route::get('/producto/obtener',                         [ProductoController::class, 'obtener']);
    Route::get('/producto/listar',                          [ProductoController::class, 'listar']);
    Route::get('/producto/listar_filtro',                   [ProductoController::class, 'listar_filtro']);

    Route::post('/producto/crear',                          [ProductoController::class, 'crear']);
    Route::post('/producto/actualizar',                     [ProductoController::class, 'actualizar']);
    Route::post('/producto/actualizar_subproducto',         [ProductoController::class, 'actualizar_subproducto']);

    Route::delete('/producto/eliminar',                     [ProductoController::class, 'eliminar']);
    Route::get('/producto/listar_imagen',                   [ProductoController::class, 'listar_imagen']);
    Route::post('/producto/crear_imagen',                   [ProductoController::class, 'crear_imagen']);
    Route::delete('/producto/eliminar_imagen',              [ProductoController::class, 'eliminar_imagen']);
    Route::put('/producto/actualizar_imagen_orden',         [ProductoController::class, 'actualizar_imagen_orden']);
    Route::post('/producto/actualizar_ficha_tecnica',       [ProductoController::class, 'actualizar_ficha_tecnica']);
    Route::get('/producto/obtener_ficha_tecnica',           [ProductoController::class, 'obtener_ficha_tecnica']);
    Route::get('/producto/obtener_imagen',                  [ProductoController::class, 'obtener_imagen']);
    
    Route::get('/producto/listar_fotos',                    [ProductoController::class, 'listar_fotos']);
    Route::post('/producto/crear_fotos',                    [ProductoController::class, 'crear_fotos']);
    Route::delete('/producto/eliminar_fotos',               [ProductoController::class, 'eliminar_fotos']);
    Route::put('/producto/actualizar_foto_orden',           [ProductoController::class, 'actualizar_foto_orden']);
    Route::get('/producto/obtener_dimension_producto',      [ProductoController::class, 'obtener_dimension_producto']);

    //Producto Categoria
    Route::get('/producto_categoria/obtener',               [ProductoCategoriaController::class, 'obtener']);
    Route::get('/producto_categoria/listar',                [ProductoCategoriaController::class, 'listar']);
    Route::post('/producto_categoria/crear',                [ProductoCategoriaController::class, 'crear']);
    Route::put('/producto_categoria/actualizar',            [ProductoCategoriaController::class, 'actualizar']);
    Route::delete('/producto_categoria/eliminar',           [ProductoCategoriaController::class, 'eliminar']);
    Route::get('/producto_categoria/listar_tipo',           [ProductoCategoriaController::class, 'listar_tipo']);

    //Producto Categoria Sub
    Route::get('/producto_categoria_sub/obtener',               [ProductoCategoriaSubController::class, 'obtener']);
    Route::get('/producto_categoria_sub/listar',                [ProductoCategoriaSubController::class, 'listar']);
    Route::post('/producto_categoria_sub/crear',                [ProductoCategoriaSubController::class, 'crear']);
    Route::put('/producto_categoria_sub/actualizar',            [ProductoCategoriaSubController::class, 'actualizar']);
    Route::delete('/producto_categoria_sub/eliminar',           [ProductoCategoriaSubController::class, 'eliminar']);
    Route::get('/producto_categoria_sub/listar_tipo',           [ProductoCategoriaSubController::class, 'listar_tipo']);
    Route::get('/producto_categoria_sub/listar_obtener',        [ProductoCategoriaSubController::class, 'listar_obtener']);

    //Web Footer
    Route::get('/web_footer/obtener',                             [WebFooterController::class, 'obtener']);
    Route::get('/web_footer/listar',                              [WebFooterController::class, 'listar']);
    Route::post('/web_footer/crear',                              [WebFooterController::class, 'crear']);
    Route::put('/web_footer/actualizar',                          [WebFooterController::class, 'actualizar']);
    Route::delete('/web_footer/eliminar',                         [WebFooterController::class, 'eliminar']);
    Route::get('/web_footer/obtener_document',                    [WebFooterController::class, 'obtener_document']);
    Route::post('/web_footer/actualizar_document',                [WebFooterController::class, 'actualizar_document']);
       
    //Web About
    Route::get('/web_slider/obtener',                             [WebSliderController::class, 'obtener']);
    Route::get('/web_slider/listar',                              [WebSliderController::class, 'listar']);
    Route::post('/web_slider/actualizar',                         [WebSliderController::class, 'actualizar']);

    //Web About
    Route::get('/web_about/obtener',                             [WebAboutController::class, 'obtener']);
    Route::get('/web_about/listar',                              [WebAboutController::class, 'listar']);
    Route::post('/web_about/actualizar',                         [WebAboutController::class, 'actualizar']);
    
    //Web Lo más vendido
    Route::get('/web_masvendido/listar',                         [WebMasVendidoController::class, 'listar']);
    Route::post('/web_masvendido/actualizar',                    [WebMasVendidoController::class, 'actualizar']);
    //Ventas: Pedidos
    Route::get('/pedidos/listar',                                [PedidosController::class, 'listar']);
    Route::get('/pedidos/obtener',                               [PedidosController::class, 'obtener']);
    Route::get('/pedidos/listar_factura',                        [PedidosController::class, 'listar_factura']);
    Route::put('/pedidos/actualizar_estado_pedido',              [PedidosController::class, 'actualizar_estado_pedido']);
    Route::get('/pedidos/listar_filtro',                         [PedidosController::class, 'listar_filtro']);
    Route::put('/pedidos/actualizar_estado_devolucion',          [PedidosController::class, 'actualizar_estado_devolucion']);
    Route::put('/pedidos/actualizar_comprobante_conforme',       [PedidosController::class, 'actualizar_comprobante_conforme']);
    Route::get('/storage/{filename}',                            [FileController::class, 'show']);
    Route::get('/storage_ckeditor/{filename}',                   [FileController::class, 'show_ckeditor']);//PARA DARLE PERSMISOS A LAS IMAGENES DE SUBIDA DE IMAGENES CKEDITO
    //=========== PARA ALMACENAR TODAS LAS IMAGENES DEL EDITOR DE TEXTO CKEDITOR====
    Route::post('/producto/crear_imagen_HtmlEditor',             [ProductoController::class, 'crear_imagen_HtmlEditor']);


    //Promociones
    Route::get('/promocion/obtener',                             [PromocionController::class, 'obtener']);
    Route::get('/promocion/listar',                              [PromocionController::class, 'listar']);
    Route::post('/promocion/crear',                              [PromocionController::class, 'crear']);
    Route::put('/promocion/actualizar',                          [PromocionController::class, 'actualizar']);
    Route::delete('/promocion/eliminar',                         [PromocionController::class, 'eliminar']);
    Route::get('/promocion/listar_membresias',                   [PromocionController::class, 'listar_membresias']);

        // Ofertas del día
    Route::get('/ofertas/obtener',                             [OfertaDelDiaController::class, 'obtener']);
    Route::get('/ofertas/listar',                              [OfertaDelDiaController::class, 'listar']);
    Route::post('/ofertas/crear',                              [OfertaDelDiaController::class, 'crear']);
    Route::put('/ofertas/actualizar',                          [OfertaDelDiaController::class, 'actualizar']);
    Route::delete('/ofertas/eliminar',                         [OfertaDelDiaController::class, 'eliminar']);
    Route::put('/ofertas/desactivar',                          [OfertaDelDiaController::class, 'desactivar']);
    Route::get('/ofertas/listar-productos',                    [OfertaDelDiaController::class, 'listarProductos']);
    

     // Precios por peso
    Route::get('/precios-peso/listar',                           [PrecioPesoController::class, 'listar']);
    Route::post('/precios-peso/crear',                           [PrecioPesoController::class, 'crear']);
    Route::put('/precios-peso/actualizar/{id}',                  [PrecioPesoController::class, 'actualizar']);
    Route::delete('/precios-peso/eliminar/{id}',                 [PrecioPesoController::class, 'eliminar']);
    Route::get('/precios-peso/obtener',                          [PrecioPesoController::class, 'obtener']);
    Route::post('/precios-peso/importar_excel',                  [PrecioPesoController::class, 'importar_excel']);


    // Costos de envío
    Route::get('/costo-envio/listar',                            [CostoEnvioController::class, 'listar']);
    Route::post('/costo-envio/crear',                            [CostoEnvioController::class, 'crear']);
    Route::put('/costo-envio/actualizar/{id}',                   [CostoEnvioController::class, 'actualizar']);
    Route::delete('/costo-envio/eliminar/{id}',                  [CostoEnvioController::class, 'eliminar']);

    // Cálculo de envío
    Route::post('/calcular-envio',                               [CalculoEnvioController::class, 'calcular']);

    // Rutas para Categorías Populares
     Route::get('/categoria-popular/listar',                         [CategoriaPopularController::class, 'listar']);
     Route::get('/categoria-popular/obtener/{id}',                   [CategoriaPopularController::class, 'obtener']);
     Route::post('/categoria-popular/crear',                         [CategoriaPopularController::class, 'crear']);
     Route::post('/categoria-popular/actualizar/{id}',                [CategoriaPopularController::class, 'actualizar']);
     Route::delete('/categoria-popular/eliminar/{id}',               [CategoriaPopularController::class, 'eliminar']);

     // Rutas para Banners Populares
     Route::get('/banner-popular/listar',                            [BannerPopularController::class, 'listar']);
     Route::get('/banner-popular/obtener/{id}',                      [BannerPopularController::class, 'obtener']);
     Route::post('/banner-popular/crear',                            [BannerPopularController::class, 'crear']);
     Route::post('/banner-popular/actualizar/{id}',                   [BannerPopularController::class, 'actualizar']);
     Route::delete('/banner-popular/eliminar/{id}',                  [BannerPopularController::class, 'eliminar']);

     //Ubigue
     Route::get('/ubigeo/listar_departamentos',             [UbigeoController::class, 'listar_departamentos']);
     Route::get('/ubigeo/obtener_provicias',                [UbigeoController::class, 'obtener_provicias']);
     Route::get('/ubigeo/obtener_distritos',                [UbigeoController::class, 'obtener_distritos']);

});

// Route::get('/programacion/export_excel',           [ProgramacionController::class, 'export_excel']);

