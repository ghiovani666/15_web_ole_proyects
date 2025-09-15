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

class UbigeoController extends Controller
{

    public function listar_departamentos()
    {
        $result = DB::table('ubigeo_peru_departments')->select('id','name')->get();
        return response()->json([
            'success' => true,
            'message' => 'Listar registros',
            'result' => $result
        ]);
    }

    public function obtener_provicias(Request $request) : JsonResponse
    {
        $department_id = $request->id_departamento;
        $result = DB::table('ubigeo_peru_provinces')->where('department_id',$department_id)->get();
        return response()->json([
            'success' => true,
            'message' => 'Obtener registros!',
            'result' => $result
        ]);
    }
    
    public function obtener_distritos(Request $request) : JsonResponse
    {
        $department_id = $request->id_departamento;
        $province_id = $request->id_distrito;

        $result = DB::table('ubigeo_peru_districts')
        ->where('department_id',$department_id)
        ->where('province_id',$province_id)
        ->get();

        return response()->json([
            'success' => true,
            'message' => 'Obtener registros!',
            'result' => $result
        ]);
    }
      
}