<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use App\Http\Resources\RolesResource;
use App\Models\Roles;
use App\Models\RolesMenu;
use Illuminate\Support\Facades\DB;

class RolesController extends Controller
{

    public function obtener(Request $request) : JsonResponse
    {
        $id = $request->id;
        $result = DB::select('select * from seguridad_roles where id_roles = ?', [$id]);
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
            'result' => Roles::orderBy('id_roles', 'DESC')->get()
        ]);
    }



    public function crear(Request $request) : JsonResponse
    {
        // Log::channel('stderr')->info($request->Activo);
		$result = Roles::create([
                'nombre'          => $request->nombre,
                'created_at'      => date("Y-m-d H:i:s"),
                'updated_at'      => date("Y-m-d H:i:s"),
                'Activo'          => $request->Activo,
        ]);
        return response()->json([
            'success' => true,
            'message' => 'Registro insertado',
            'result' =>  new RolesResource($result)
        ]);
    }

    public function actualizar(Request $request) : JsonResponse
    {
        $id = $request->input('id');
        
        $result = Roles::where('id_roles',$id)
                ->update([
                    'nombre'          => $request->nombre,

                    'updated_at'      => date("Y-m-d H:i:s"),
                    'Activo'          => $request->Activo,
                    ]);
       
        return response()->json([
            'success' => true,
            'message' => 'Registro actualizado',
            'result'  => $result
        ]);
    }

    public function eliminar(Request $request) : JsonResponse
    {
        $id = $request->input('id');
        $result = Roles::where('id_roles',$id)->delete();
 
        return response()->json([
            'success' => true,
            'message' => 'Registro eliminado!',
            'result'  => $result
        ]);
    }

    //======= Seleccion multiple =========
    
    public function obtener_asignar(Request $request) : JsonResponse
    {
        $id_perfil = $request->id_perfil;
        $cadena_id_roles = $request->id_roles;
        $result = DB::select('CALL USP_SEGURIDAD_ROLES_ASIGNAR(?,?)', [$id_perfil, $cadena_id_roles]);
        return response()->json([
            'success' => true,
            'message' => 'Registros asignados!',
            'result' => $result
        ]);
    }

    public function obtener_lista(Request $request) : JsonResponse
    {
        $id_perfil = $request->id_perfil;
        $result = DB::select('CALL USP_SEGURIDAD_ROLES_OBTENER_LISTA(?)', [$id_perfil]);
        return response()->json([
            'success' => true,
            'message' => 'Obtener registros!',
            'result' => $result
        ]);
    }

    public function obtener_check(Request $request) : JsonResponse
    {
        $id_perfil = $request->id_perfil;
        $result = DB::select('CALL USP_SEGURIDAD_ROLES_OBTENER_CHECK(?)', [$id_perfil]);
        return response()->json([
            'success' => true,
            'message' => 'Obtener registros!',
            'result' => $result
        ]);
    }

    public function obtener_eliminar(Request $request) : JsonResponse
    {
        $id_roles_perfil = $request->input('id');
        $result = DB::select('CALL USP_SEGURIDAD_ROLES_OBTENER_ELIMINAR(?)', [$id_roles_perfil]);
        return response()->json([
            'success' => true,
            'message' => 'Registro eliminado!',
            'result'  => $result
        ]);
    }

    public function eliminar_multiple(Request $request) : JsonResponse
    {
        $id_roles_perfil = $request->input('id_roles_perfil');
        $result = DB::select('CALL USP_SEGURIDAD_ROLES_ELIMINAR_MULTIPLE(?)', [$id_roles_perfil]);
        return response()->json([
            'success' => true,
            'message' => 'Registro eliminado!',
            'result'  => $result
        ]);
    }

    public function agregar_permisos(Request $request) : JsonResponse
    {

        /*
            function special_chunk($array, $size) {
                $chunks = array_chunk($array, $size);
                $count = count($chunks);
                
                if( count($chunks[$count-1]) < $size ) {
                    $chunks[$count-2] = array_merge($chunks[$count-2], $chunks[$count-1]);
                    unset($chunks[$count-1]);
                }
                return $chunks;
            }

            $languages = ['php', 'mysql', 'java', 'nodejs', 'ruby', 'go', 'c#'];
            $languages2 ="1|2|3|4|5|44|45|46|47|4478";
            $pieces = explode("|", $languages2);
            $arrasy= special_chunk($pieces,20) 	;
        */

        $id_roles = $request->id_roles;
        $id_menu = $request->id_menu;
        $id_menu_Arrays = explode("|", $id_menu);
 
        DB::beginTransaction();
        
        try {
            // $isValue = RolesMenu::where('id_roles', '=', $id_roles)
            // ->where('id_roles', '=',$id_menu)
            // ->get(); 
            RolesMenu::where('id_roles',$id_roles)->delete(); 

            foreach($id_menu_Arrays as $row){
                RolesMenu::insert(array(
                    'id_roles' => $id_roles,
                    'id_menu' => $row,
                ));
            }
            // all good

            DB::commit();
        } catch (\Exception $e) {
            Log::channel('stderr')->info($e);
            DB::rollback();
            // something went wrong
        }

        /*
        $result = DB::select('CALL USP_SEGURIDAD_ROLES_ASIGNAR_PERMISOS(?,?)', [$id_roles,$id_menu]);
        */
        return response()->json([
            'success' => true,
            'message' => 'Registros asignados!',
            'result' => 1
        ]);
    }

    public function listar_treeview(Request $request)
    {
        $id_roles = $request->input('id_roles');
        // Log::channel('stderr')->info($id_roles);
         $allUsers = DB::select('call USP_SEGURIDAD_PERFIL_MENU_LISTAR_TREEVIEW(?)',[$id_roles]);
        return response()->json([
            'success' => true,
            'message' => 'Listar registros',
            'result' => $allUsers
        ]);
    }

}