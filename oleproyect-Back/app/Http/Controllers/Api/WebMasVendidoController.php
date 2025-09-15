<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use App\Models\WebMasVendido;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class WebMasVendidoController extends Controller
{

    public function listar()
    {
        return response()->json([
            'success' => true,
            'message' => 'Listar registros',
            'result' => WebMasVendido::orderBy('id_mas_vendido', 'ASC')->get()
        ]);
    }

    public function actualizar(Request $request) : JsonResponse
    {
        // Log::channel('stderr')->info($request->id_mas_vendido);
        if($request->hasFile('image')){
            $result = WebMasVendido::where('id_mas_vendido',$request->id_mas_vendido)->get();
        
            if(!empty($result[0]->url_imagen)){//existe
                unlink(public_path($result[0]->url_imagen));
            }
       
            $file = $request->file("image");           
            $ext = $file->getClientOriginalExtension();
            $filename_ = time().'.'.$ext; 
            $filename = $file->storeAs('storage_/masvendido', $filename_,['disk' => 'public_imagenes']);
            WebMasVendido::where('id_mas_vendido',$request->id_mas_vendido)->update(['url_imagen'=> $filename]);
        } 

        DB::beginTransaction();
        
        try {

            $id = $request->input('id_mas_vendido');
            $result = WebMasVendido::where('id_mas_vendido',$id)
                    ->update([
                        'titulo'        => $request->titulo,
                        'descripcion'   => $request->descripcion,
                        'precio'   => $request->precio,

                        'updated_at'    => date("Y-m-d H:i:s"),
                        'Activo'        => $request->Activo,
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

}