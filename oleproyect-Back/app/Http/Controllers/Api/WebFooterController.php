<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use App\Http\Resources\VendedorResource;
use App\Models\WebFooter;
use Illuminate\Support\Facades\DB;

class WebFooterController extends Controller
{

    public function obtener(Request $request) : JsonResponse
    {
        $id = $request->id;
        $result = DB::select('select * from web_footer where id_footer = ?', [$id]);
        return response()->json([
            'success' => true,
            'message' => 'Obtener registros!',
            'result' => $result
        ]);
    }
    public function listar()
    {
        return response()->json([
            'success' => true,
            'message' => 'Listar registros',
            'result' => WebFooter::orderBy('id_footer', 'DESC')->get()
        ]);
    }

    public function crear(Request $request) : JsonResponse
    {
        // Log::channel('stderr')->info($request->Activo);
		$result = WebFooter::create([
                    'nombre'          => $request->nombre,
                    'created_at'      => date("Y-m-d H:i:s"),
                    'updated_at'      => date("Y-m-d H:i:s"),
                    'Activo'          => $request->Activo,
            
        ]);
        return response()->json([
            'success' => true,
            'message' => 'Registro insertado',
            'result' =>  $result
        ]);
    }

    public function actualizar(Request $request) : JsonResponse
    {
        DB::beginTransaction();
        
        try {

            $id = $request->input('id_footer');
            $result = WebFooter::where('id_footer',$id)
                    ->update([
                        'nuestros_horarios'             => $request->nuestros_horarios,
                        'sobre_la_empresa'                 => $request->sobre_la_empresa,
                        'red_social_facebook'           => $request->red_social_facebook,
                        'red_social_youtobe'            => $request->red_social_youtobe,

                        'red_social_twitter'            => $request->red_social_twitter,
                        'red_social_instagram'          => $request->red_social_instagram,
                        'red_social_linkedin'           => $request->red_social_linkedin,

                        
                        'contacto_direccion'            => $request->contacto_direccion,
                        'contacto_telefono'             => $request->contacto_telefono,
                        'contacto_email'                => $request->contacto_email,
                        'url_mapa'                      => $request->url_mapa,

        
                        'updated_at'                    => date("Y-m-d H:i:s"),
                        'Activo'                        => $request->Activo,
                        ]);

            DB::commit();
        } catch (\Exception $e) {
            Log::channel('stderr')->info($e);
            DB::rollback();
            // something went wrong
        }
       
        return response()->json([
            'success' => true,
            'message' => 'Registro actualizado',
            'result'  => $result
        ]);
    }

    public function eliminar(Request $request) : JsonResponse
    {
        $id = $request->input('id');
        $result = WebFooter::where('id_footer',$id)->delete();
 
        return response()->json([
            'success' => true,
           'message' => 'Registro eliminado!',
            'result'  => $result
        ]);
    }


    public function obtener_document(Request $request) : JsonResponse
    {
        $id = $request->id_footer_terminos;
        $result = DB::select('select * from web_terminos where id_footer_document = ?', [$id]);
        return response()->json([
            'success' => true,
            'message' => 'Obtener registros!',
            'result' => $result
        ]);
    }

    public function actualizar_document(Request $request) : JsonResponse
    {
        // Log::channel('stderr')->info($request->titulo);
        DB::beginTransaction();
        
        try {
            $id_footer_document = $request->input('id_footer_document');
          
            $result = DB::select('UPDATE web_terminos SET titulo = ?, descripcion =?, Activo = ? WHERE `id_footer_document` = ?', [
                $request->titulo,
                $request->descripcion,
                $request->Activo,
                $id_footer_document,
            ]);

            DB::commit();
        } catch (\Exception $e) {
            Log::channel('stderr')->info($e);
            DB::rollback();
            // something went wrong
        }
       
        return response()->json([
            'success' => true,
            'message' => 'Actualizado correctamente',
            'result'  => $result
        ]);
    }

}