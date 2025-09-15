<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Web\HomeController;
use App\Http\Controllers\Web\AboutController;
use App\Http\Controllers\Web\TerminosController;
use App\Http\Controllers\Web\ShopDetailController;
use App\Http\Controllers\Web\GaleriaController;
use App\Http\Controllers\Web\WishlistController;
use App\Http\Controllers\Web\PedidosController;
use App\Http\Controllers\Web\ContactoController;
use App\Http\Controllers\Web\CheckoutController;
use App\Http\Controllers\GoogleController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Web\PaymentController;
use App\Http\Controllers\Web\LibroReclamosController;
use App\Http\Controllers\CulqiPaymentController;
use App\Http\Controllers\Web\CalcularEnvioController;
use App\Http\Controllers\Web\SuscriptoresController;
use App\Models\Producto;
use App\Models\ProductoCategoria;
use App\Models\ProductoCategoriaSub;
use Illuminate\Http\Response;
use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\Tags\Url;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

//::::::::::::::::::::::: WEB : HOME ::::::::::::::::::::::::::
Route::get('/',                                       [HomeController::class, 'Home'])->name('home');
// Route::get('/home',                                   [HomeController::class, 'Home']);
//::::::::::::::::::::::: WEB: LOGEO ::::::::::::::::::::::::::
Auth::routes();
Route::get('/web_session_login',                    [HomeController::class, 'web_session_login']);
Route::post('/home_favori/agregar_favorito',        [HomeController::class, 'agregar_favorito']);
Route::post('/home_favori/eliminar_favorito',       [HomeController::class, 'eliminar_favorito']);

//::::::::::::::::::::::: WEB: LOGEO ::::::::::::::::::::::::::
// Route::get('login',                              [AuthController::class, 'index'])->name('login');
Route::post('login',                                [AuthController::class, 'postLogin'])->name('login');
Route::get('registration',                          [AuthController::class, 'registration'])->name('register');
Route::post('post-registration',                    [AuthController::class, 'postRegistration'])->name('register.post');
// Route::get('home',                                  [AuthController::class, 'dashboard']);
Route::get('logout',                                [AuthController::class, 'logout'])->name('logout');

// VERIFICARCION POR CORREO
Route::get('home',                                    [AuthController::class, 'dashboard'])->middleware(['auth', 'is_verify_email']);
Route::get('account/verify/{token}',                  [AuthController::class, 'verifyAccount'])->name('user.verify');

// RECUPERAR CONTRASEÑA
Route::get('forget-password',                         [ForgotPasswordController::class, 'showForgetPasswordForm'])->name('forget.password.get');
Route::post('forget-password',                        [ForgotPasswordController::class, 'submitForgetPasswordForm'])->name('forget.password.post');
Route::get('reset-password/{token}',                  [ForgotPasswordController::class, 'showResetPasswordForm'])->name('reset.password.get');
Route::post('reset-password',                         [ForgotPasswordController::class, 'submitResetPasswordForm'])->name('reset.password.post');

//::::::::::::::::::::::: WEB: HOME ::::::::::::::::::::::::::
Route::get('/web_about',                            [AboutController::class, 'web_about']);
Route::get('/web_gallery_list',                     [HomeController::class, 'web_gallery_list']);
Route::get('/web_gallery_2cols',                    [HomeController::class, 'web_gallery_2cols']);
Route::get('/web_gallery_4cols',                    [HomeController::class, 'web_gallery_4cols']);
Route::get('/web_ubicacion',                        [HomeController::class, 'web_ubicacion']);
//BUSCAR PRODUCTOS
Route::get('/web_buscar_productos',                 [HomeController::class, 'searchProducts'])->name('products.search');

//::::::::::::::::::::::: WEB: CONTACTO ::::::::::::::::::::::::::
Route::get('/web_contact',                          [ContactoController::class, 'web_contact']);
Route::post('/web_contact_submit',                  [ContactoController::class, 'submitForm'])->name('contact.submit');

//===== DETALLE TERMINOS CONDICIONES ======
Route::get('/web_terminos',                                         [TerminosController::class, 'web_terminos']);

//===== DETALLE PRODUCTO ======
Route::get('/web_shopDetail/{id}',                                  [ShopDetailController::class, 'web_shopDetail']);
Route::post('/web_shopDetail_agragar',                              [ShopDetailController::class, 'web_shopDetail_agragar']);
Route::get('/web_shopDetail_lista',                                 [ShopDetailController::class, 'web_shopDetail_lista']);
Route::post('/web_shopDetail_eliminar',                             [ShopDetailController::class, 'web_shopDetail_eliminar']);
Route::post('/web_shopDetail_actualizar',                           [ShopDetailController::class, 'web_shopDetail_actualizar']);

//===== DETALLE GALERIA ======
Route::get('/web_gallery/{category?}/{subcategory?}',               [GaleriaController::class, 'web_galeria_listar'])->name('web_gallery');

//===== DETALLE LISTA DESEOS ======
Route::get('/web_wishlist',                                         [WishlistController::class, 'web_wishlist']);

//===== OPERACIONES(OPE) - CLIENTE ======
Route::get('/ope_pedidos/listar_pedidos',                        [PedidosController::class, 'listar_pedidos']);
Route::post('/ope_pedidos/listar_pedidos_paginar',               [PedidosController::class, 'listar_pedidos_paginar']);
Route::post('/ope_pedidos/listar_pedidos_obtener',               [PedidosController::class, 'listar_pedidos_obtener']);

//===== COMPRAR PEDIDO ======
Route::get('/web_checkout/index',                                [CheckoutController::class, 'index']);
Route::post('/web_checkout/enviar_pago',                         [CheckoutController::class, 'enviar_pago']);
Route::get('/web_myAccount/{codigo}/{total}',                    [HomeController::class, 'web_myAccount']);

// Callback / Webhook
// Izipay puede notificarte cuando el pago se complete. Configura una ruta en web.php:
Route::controller(GoogleController::class)->group(function () {
  Route::get('auth/google', 'redirectToGoogle')->name('auth.google');
  Route::get('auth/google/callback', 'handleGoogleCallback');
});

//::::::::::::::::::::::: WEB: LIBRO DE RECLAMOS ::::::::::::::::::::::::::
Route::get('/web_libro_reclamos',                          [LibroReclamosController::class, 'web_libro_reclamos']);
Route::post('/web_libro_reclamos_enviar',                  [LibroReclamosController::class, 'web_libro_reclamos_enviar'])->name('libro_reclamos.enviar');

//===== DETALLE PRODUCTO : ENVIOS ======
Route::get('/web_calcular_envio/{department}/lista_distritos',      [CalcularEnvioController::class, 'lista_distritos']);
Route::post('/web_calcular_envio/calcular_envio',                   [CalcularEnvioController::class, 'calcular_envio']);


// ========= Es una ruta para el compilador de admin ==========================
Route::get('/admin/{any?}', function () {
  return file_get_contents(public_path('admin/index.html'));
})->where('any', '.*');

Route::get('/admin', function () {
  return file_get_contents(public_path('admin/index.html'));
});

//=============================== PROCESOS DE PAGO CULQUI===============================
//***************************************************************************** */
Auth::routes(["verify" => true]);

Route::post('/web_checkout/generar-formulario-culqi',       [CheckoutController::class, 'generarFormularioCulqi']);
Route::post('/web_checkout/procesar-token-culqi',           [CheckoutController::class, 'procesarTokenCulqi']);

//===== WEB: TERMINOS Y CONDICIONES ======
Route::get('/web_politica_privacidad',                      [HomeController::class, 'web_politica_privacidad']);
Route::get('/web_terminos_condiciones',                     [HomeController::class, 'web_terminos_condiciones']);
Route::get('/web_servicio_cliente',                         [HomeController::class, 'web_servicio_cliente']);
Route::get('/web_delivery_informacion',                     [HomeController::class, 'web_delivery_informacion']);
Route::get('/web_garantia',                                 [HomeController::class, 'web_garantia']);
Route::get('/web_devoluciones',                             [HomeController::class, 'web_devoluciones']);

//===== SUSCRIPTORES ======
Route::post('/subscribe',                                   [SuscriptoresController::class, 'crear_suscriptores'])->name('subscribe');
Route::get('/unsuscribe',                                   [SuscriptoresController::class, 'showUnsubscribeForm'])->name('unsubscribe.form');
Route::post('/unsuscribe',                                  [SuscriptoresController::class, 'unsubscribe'])->name('unsubscribe');



Route::get('/robots.txt', function () {
  $content = "User-agent: *\n";
  $content .= "Disallow: /admin/\n";
  $content .= "Disallow: /storage/\n";
  $content .= "Disallow: /vendor/\n";
  $content .= "Disallow: /node_modules/\n";
  $content .= "Allow: /public/storage/\n";
  $content .= "Allow: /uploads/\n";
  $content .= "Sitemap: " . url('/sitemap.xml') . "\n";

  return Response::make($content, 200, ['Content-Type' => 'text/plain']);
});


// ===================PARA EL SEO ==================
// Ruta para el sitemap.xml

Route::get('/sitemap.xml', function () {
    $sitemap = Sitemap::create();

    // Agregar URLs estáticas principales
    $sitemap->add(Url::create('/')
        ->setPriority(1.0)
        ->setChangeFrequency(Url::CHANGE_FREQUENCY_DAILY));

    $sitemap->add(Url::create('/web_about')
        ->setPriority(0.8)
        ->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY));

    $sitemap->add(Url::create('/web_contact')
        ->setPriority(0.7)
        ->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY));

    // Agregar URLs de productos
    if (class_exists('App\Models\Producto')) {
        $products = Producto::where('Activo', 'S')->get();
        foreach ($products as $product) {
            $sitemap->add(Url::create("/web_shopDetail/{$product->id_producto}")
                ->setLastModificationDate($product->updated_at)
                ->setPriority(0.8)
                ->setChangeFrequency(Url::CHANGE_FREQUENCY_WEEKLY));
        }
    }

    // Agregar URLs de categorías (si existen)
    if (class_exists('App\Models\ProductoCategoriaSub')) {
        $categories = ProductoCategoriaSub::where('Activo', 'S')->get();
        foreach ($categories as $category) {
            $sitemap->add(Url::create("/web_shop/{$category->id_producto_categoria_sub}")
                ->setPriority(0.7)
                ->setChangeFrequency(Url::CHANGE_FREQUENCY_WEEKLY));
        }
    }

    // Agregar URLs de galerías (sin parámetros)
    if (class_exists('App\Models\ProductoCategoria')) {
        $galerias = ProductoCategoria::where('Activo', 'S')->get();
        foreach ($galerias as $galeria) {
            $sitemap->add(Url::create("/web_gallery/{$galeria->id_producto_categoria}")
                ->setLastModificationDate($galeria->updated_at)
                ->setPriority(0.6)
                ->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY));
        }
    }

    // URLs informativas (agrupadas por prioridad)
    $mediumPriorityPages = [
        '/web_servicio_cliente' => 0.6,
        '/web_delivery_informacion' => 0.6,
        '/web_garantia' => 0.6,
    ];

    foreach ($mediumPriorityPages as $url => $priority) {
        $sitemap->add(Url::create($url)
            ->setPriority($priority)
            ->setChangeFrequency(Url::CHANGE_FREQUENCY_YEARLY));
    }

    $lowPriorityPages = [
        '/web_politica_privacidad' => 0.3,
        '/web_terminos_condiciones' => 0.3,
        '/web_devoluciones' => 0.3,
        '/web_libro_reclamos' => 0.3,
    ];

    foreach ($lowPriorityPages as $url => $priority) {
        $sitemap->add(Url::create($url)
            ->setPriority($priority)
            ->setChangeFrequency(Url::CHANGE_FREQUENCY_NEVER));
    }

    return response($sitemap->render(), 200, [
        'Content-Type' => 'application/xml'
    ]);
});
