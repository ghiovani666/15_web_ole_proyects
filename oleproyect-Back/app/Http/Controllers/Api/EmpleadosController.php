<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use App\Http\Resources\EmpleadoResource;
use App\Models\Empleados;
use Illuminate\Support\Facades\DB;

class EmpleadosController extends Controller
{

    public function obtener(Request $request) : JsonResponse
    {
        $id = $request->id;
        $result = DB::select('select * from administracion_empleado where id_empleado = ?', [$id]);
        return response()->json([
            'success' => true,
            'message' => 'Obtener registros!',
            'result' => $result
        ]);
    }
    
    public function listar()
    {
        $result = DB::select('CALL USP_ADMINISTRACION_EMPLEADO_LISTAR()');
        return response()->json([
            'success' => true,
            'message' => 'Listar registros',
            'result' => $result
        ]);
    }

    public function crear(Request $request) : JsonResponse
    {
        // Log::channel('stderr')->info($request->Activo);
		$result = Empleados::create([
            // 'id_perfil'       => $request->id_perfil,
            'nombre'          => $request->nombre,
            'apellido'        => $request->apellido,
            'telefono'        => $request->telefono,
            'email'           => $request->email,
            'direccion'       => $request->direccion,
            'dni'             => $request->dni,

            'created_at'      => date("Y-m-d H:i:s"),
            'updated_at'      => date("Y-m-d H:i:s"),
            'Activo'          => $request->Activo,
            
        ]);
        return response()->json([
            'success' => true,
            'message' => 'Registro insertado',
            'result' =>  new EmpleadoResource($result)
        ]);
    }

    public function actualizar(Request $request) : JsonResponse
    {
        $id = $request->input('id');
        $result = Empleados::where('id_empleado',$id)
                ->update([
                        // 'id_perfil'       => $request->id_perfil,
                        'nombre'          => $request->nombre,
                        'apellido'        => $request->apellido,
                        'telefono'        => $request->telefono,
                        'email'           => $request->email,
                        'direccion'       => $request->direccion,
                        'dni'             => $request->dni,
            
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
        $result = Empleados::where('id_empleado',$id)->delete();
 
        return response()->json([
            'success' => true,
            'message' => 'Registro eliminado!',
            'result'  => $result
        ]);
    }
}