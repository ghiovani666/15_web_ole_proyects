<?php

namespace App\Http\Controllers\Web;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Lang;
use Session;
use RealRashid\SweetAlert\Facades\Alert;

class WishlistController  extends Controller {

    public function web_wishlist(){
        
        if(Auth::check()){
            
            $listProductIndex = DB::select('CALL USP_WEB_PRODUCTO_LISTAR_DESEOS(?)',[Auth::user()->id]);

            // dd($listProductIndex);
            // exit;
            return view('web.pages.web_wishlist')->with(compact('listProductIndex'));
        }else{
            //$listProductIndex = [];
           // Alert::success('Success Title', 'Success Message');
            return redirect()->intended('/')->with('messagePrimeroDebeIniciarSesion', '¡Primero debe iniciar sesión!');
        }
    }


    public function agregar_favorito(Request $request)
    {
        $id_producto_ = $request->input('id_producto');

        if(Auth::check()){

            DB::beginTransaction();
            try {
                   $insertLastId = DB::table('web_favoritos')->insertGetId([
                        'id_usuario'               => Auth::user()->id, 
                        'id_producto'           => $id_producto_, 
                     
                        'created_at'            => date("Y-m-d H:i:s"),
                        'updated_at'            => date("Y-m-d H:i:s")
                      ]);
 
                DB::commit();

                $isHtml="";
                $isHtml.='<a href="javascript:void(0)" id="idActualizarDivFavorito'.$id_producto_.'" type="button" class="clsBotonAgragarFavorito clsActionDelete" onclick="clsActionDelete('.$id_producto_.','.$insertLastId.')"><i class="mdi mdi-cards-heart"></i></a>';
                  // all good
                return json_encode(['data' => $isHtml,'mensaje' => 'Se agregado a Lista de deseos!','state' => 'ok']);
            } catch (\Exception $e) {
                DB::rollback();
                // something went wrong
                return json_encode(['data' =>  $e->getMessage(),'state' => 'error']);
            }


        }else{
            return json_encode(['data' =>  Lang::get('CHECKOUT.MENSAJE.REGISTRESE.LOGIN'),'state' => 'login']);
        }
    }

    public function eliminar_favorito(Request $request)
    {
            $id_favorito_ = $request->input('id_favorito');
            $id_producto_ = $request->input('id_producto');

            DB::beginTransaction();
            try {
                DB::table('web_favoritos')->where('id_favorito',$id_favorito_)->delete();
 
                DB::commit();
                $isHtml="";
                $isHtml.=' <a href="javascript:void(0)" id="idActualizarDivFavorito'.$id_producto_.'" type="button" class="clsBotonAgragarFavorito clsActionAdd" onclick="clsActionAdd('.$id_producto_.')"><i class="mdi mdi-cards-heart-outline"></i></a>';
  
                // all good
                return json_encode(['data' => $isHtml,'mensaje' => 'Se elimino de Lista de deseos!','state' => 'ok']);

            } catch (\Exception $e) {
                DB::rollback();
                // something went wrong
                return json_encode(['data' =>  $e->getMessage(),'state' => 'error']);
            }
    }

}