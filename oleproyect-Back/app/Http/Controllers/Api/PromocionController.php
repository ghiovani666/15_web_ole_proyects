<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use App\Http\Resources\UserResource;
use App\Models\Promociones;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PromocionController extends Controller
{

    public function obtener(Request $request): JsonResponse
    {
        $id_promociones = $request->id_promociones;
        $result = DB::select('select * from oferta_promociones where id_promociones = ?', [$id_promociones]);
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
            'result' => Promociones::orderBy('id_promociones', 'DESC')->get()
        ]);
    }



    public function crear(Request $request): JsonResponse
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'required|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'id_membresia' => 'nullable|exists:oferta_promociones_membresia,id_membresia',
        ]);

        $result = Promociones::create([
            'nombre'                => $request->nombre,
            'descripcion'           => $request->descripcion,
            'start_date'            => $request->start_date,
            'end_date'              => $request->end_date,
            'id_membresia'          => $request->id_membresia,

            'created_at'            => date("Y-m-d H:i:s"),
            'updated_at'            => date("Y-m-d H:i:s"),
            'Activo'                => $request->Activo, //Es un String de "N" o "S"
        ]);
        return response()->json([
            'success' => true,
            'message' => 'Registro insertado',
            'result' => $result
        ]);
    }

    public function actualizar(Request $request): JsonResponse
    {
        $id_promociones = $request->input('id_promociones');

        $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'required|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'id_membresia' => 'nullable|exists:oferta_promociones_membresia,id_membresia',
        ]);

        $result = Promociones::where('id_promociones', $id_promociones)
            ->update([
                'nombre'                => $request->nombre,
                'descripcion'           => $request->descripcion,
                'start_date'            => Carbon::parse($request->start_date)->format('Y-m-d H:i:s'),
                'end_date'              => Carbon::parse($request->end_date)->format('Y-m-d H:i:s'),
                'id_membresia'          => $request->id_membresia,

                'updated_at'            => date("Y-m-d H:i:s"),
                'Activo'                => $request->Activo,
            ]);

        return response()->json([
            'success' => true,
            'message' => 'Registro actualizado',
            'result'  => $result
        ]);
    }

    public function eliminar(Request $request): JsonResponse
    {
        $id_promociones = $request->input('id_promociones');
        $result = Promociones::where('id_promociones', $id_promociones)->delete();

        return response()->json([
            'success' => true,
            'message' => 'Registro eliminado!',
            'result'  => $result
        ]);
    }

    public function listar_membresias()
    {
         $result = DB::select('select * from oferta_promociones_membresia ORDER BY id_membresia DESC');
        return response()->json([
            'success' => true,
            'message' => 'Listar registros',
            'result' => $result
        ]);
    }
}
