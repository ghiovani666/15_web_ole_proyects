<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Api\BannerPopularController;
use App\Http\Controllers\Api\CategoriaPopularController;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\OfertaDelDia;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Facades\Log;
use Session;
use App\Models\Producto;

class HomeController  extends Controller
{

    public function web_session_login()
    {
        return view('auth.login');
    }

    public function Home()
    {
        $sliderData = DB::table('web_slider')->whereIn('id_slider', array(1, 2, 3))->get();
        $listProductIndex = DB::select('CALL USP_WEB_PRODUCTO_LISTAR()');
        $masVendido = DB::select('CALL USP_WEB_PRODUCTO_LISTAR_MAS_VENDIDOS()');

        // Instanciar el controlador API
        $apiCategoriaController = new CategoriaPopularController();
        $apiBannerController = new BannerPopularController();
        // Llamar al método deseado
        $resultadoCategoria = $apiCategoriaController->listar();
        $resultadoBanner = $apiBannerController->listar();

        $oferta = OfertaDelDia::with('producto')
            ->where('Activo', 'S')
            ->where('start_time', '<=', now())
            ->where('end_time', '>=', now())
            ->whereRaw('cantidad_disponible > cantidad_vendida')
            ->first();
        $segunda_oferta = OfertaDelDia::with('segundo_producto')
            ->whereNotNull('segundo_id_producto') // Solo registros con segundo producto
            ->where('Activo', 'S') // Y que esté activo
            ->first();

        // Convertir las fechas a objetos Carbon si no lo están
        if ($oferta) {
            $oferta->start_time = \Carbon\Carbon::parse($oferta->start_time);
            $oferta->end_time = \Carbon\Carbon::parse($oferta->end_time);
        }

        // var_dump(json_encode($segunda_oferta));
        // exit;
        // Log::channel('stderr')->info("test" . json_encode($oferta));

        return view('web.pages.index')
            ->with(compact('sliderData'))
            ->with(compact('oferta'))
            ->with(compact('segunda_oferta'))
            ->with(compact('listProductIndex'))
            ->with(compact('resultadoCategoria'))
            ->with(compact('resultadoBanner'))
            ->with(compact('masVendido'));
    }

    public function web_shopDetail_lista()
    {
        return view('web.pages.web_shopDetail_lista');
    }

    public function web_myAccount($codigo_pedido, $total)
    {
        return view('web.pages.web_myAccount')->with(compact('codigo_pedido', 'total'));
    }


    public function web_gallery_list()
    {
        return view('web.pages.web_gallery_list');
    }

    public function web_gallery_2cols()
    {
        return view('web.pages.web_gallery_2cols');
    }

    public function web_gallery_4cols()
    {
        return view('web.pages.web_gallery_4cols');
    }

    public function web_ubicacion()
    {
        return view('web.pages.web_ubicacion');
    }

    public function agregar_favorito(Request $request)
    {
        $id_producto_ = $request->input('id_producto');

        if (Auth::check()) {

            DB::beginTransaction();
            try {
                $insertLastId = DB::table('web_favoritos')->insertGetId([
                    'id_usuario'               => Auth::user()->id,
                    'id_producto'           => $id_producto_,

                    'created_at'            => date("Y-m-d H:i:s"),
                    'updated_at'            => date("Y-m-d H:i:s")
                ]);

                DB::commit();

                $isHtml = "";
                $isHtml .= '<a href="javascript:void(0)" id="idActualizarDivFavorito' . $id_producto_ . '" type="button" class="clsBotonAgragarFavorito clsActionDelete" onclick="clsActionDelete(' . $id_producto_ . ',' . $insertLastId . ')"><i class="fa-solid fa-check"></i></a>';
                // all good
                return json_encode(['data' => $isHtml, 'mensaje' => 'Se agregado a Lista de deseos!', 'state' => 'ok']);
            } catch (\Exception $e) {
                DB::rollback();
                // something went wrong
                return json_encode(['data' =>  $e->getMessage(), 'state' => 'error']);
            }
        } else {
            return json_encode(['data' =>  Lang::get('CHECKOUT.MENSAJE.REGISTRESE.LOGIN'), 'state' => 'login']);
        }
    }

    public function eliminar_favorito(Request $request)
    {
        $id_favorito_ = $request->input('id_favorito');
        $id_producto_ = $request->input('id_producto');

        DB::beginTransaction();
        try {
            DB::table('web_favoritos')->where('id_favorito', $id_favorito_)->delete();

            DB::commit();
            $isHtml = "";
            $isHtml .= ' <a href="javascript:void(0)" id="idActualizarDivFavorito' . $id_producto_ . '" type="button" class="clsBotonAgragarFavorito clsActionAdd" onclick="clsActionAdd(' . $id_producto_ . ')"><i class="fa-regular fa-heart"></i></a>';

            // all good
            return json_encode(['data' => $isHtml, 'mensaje' => 'Se elimino de Lista de deseos!', 'state' => 'ok']);
        } catch (\Exception $e) {
            DB::rollback();
            // something went wrong
            return json_encode(['data' =>  $e->getMessage(), 'state' => 'error']);
        }
    }

    public function searchProducts(Request $request)
    {
        $query = $request->input('query');

        $products = Producto::where('nombre', 'like', "%$query%")
            ->orWhere('descripcion', 'like', "%$query%")
            ->select('id_producto', 'nombre', 'precio', 'url_imagen')
            ->limit(10)
            ->get();

        return response()->json($products);
    }

    private function documentTerminos($id)
    {
        return DB::table('web_terminos')->whereIn('id_footer_document', [$id])->get();
    }

    public function web_politica_privacidad()
    {
        $terminosData = $this->documentTerminos(3);
        return view('web.pages.web_doc_politica_privacidad')->with(compact('terminosData'));
    }

    //=======================LISTA DE DOCUMENTACIONES ECOMMERCE ==========================

    public function web_terminos_condiciones()
    {
        $terminosData = $this->documentTerminos(2);
        return view('web.pages.web_doc_terminos_condiciones')->with(compact('terminosData'));
    }

    public function web_devoluciones()
    {
        $terminosData = $this->documentTerminos(5);
        return view('web.pages.web_doc_garantia')->with(compact('terminosData'));
    }

    public function web_garantia()
    {
        $terminosData = $this->documentTerminos(6);
        return view('web.pages.web_doc_garantia')->with(compact('terminosData'));
    }

    public function web_servicio_cliente()
    {
        $terminosData = $this->documentTerminos(1);
        return view('web.pages.web_doc_servicio_cliente')->with(compact('terminosData'));
    }

    public function web_delivery_informacion()
    {
        $terminosData = $this->documentTerminos(4);
        return view('web.pages.web_doc_delivery_informacion')->with(compact('terminosData'));
    }
}
