<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Imports\PreciosPesoImport;
use App\Models\PrecioPeso;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Facades\Excel;

class PrecioPesoController extends Controller
{
    public function listar()
    {
        $result = DB::select('CALL USP_WEB_OFERTAS_GESTION_PRECIOS_PESO_LISTAR()');
        return response()->json(['success' => true, 'result' => $result]);
    }
    
    public function crear(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'rango_min' => 'required|numeric|min:0',
            'rango_max' => 'required|numeric|gt:rango_min',
            'precio' => 'required|numeric|min:0',
            'Activo' => 'nullable|string|max:255',
            // Nuevas reglas de validación para los campos adicionales (ajusta según sea necesario)
            'pago_contra_entrega' => 'nullable|boolean',
            'hora_regresiva' => 'nullable|string|max:255',
            'hora_regresiva_descripcion' => 'nullable|string|max:255',
            'paqueta_medidas' => 'nullable|string|max:255',
            'paquete_dimencion' => 'nullable|numeric|min:0',
            'address_id_departamento' => 'nullable|string|max:255',
            'address_id_provincia' => 'nullable|string|max:255',
            'address_ubigueo' => 'nullable|string|max:255',
            'address_departamento' => 'nullable|string|max:255',
            'address_provincia' => 'nullable|string|max:255',
            'address_distrito' => 'nullable|string|max:255',
            'address_direccion' => 'nullable|string|max:255',
        ]);


        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        DB::select('CALL USP_WEB_OFERTAS_GESTION_PRECIOS_PESO(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)', [ // Se agregó un '?'
            'INSERT',
            null, // p_id
            $request->rango_min,
            $request->rango_max,
            $request->precio,
            $request->Activo ?? true,
            // Nuevos campos
            $request->pago_contra_entrega ?? null,
            $request->hora_regresiva ?? null,
            $request->hora_regresiva_descripcion ?? null,
            $request->paqueta_medidas ?? null,
            $request->paquete_dimencion ?? null,
            $request->address_id_departamento ?? null,
            $request->address_id_provincia ?? null,
            $request->address_ubigueo ?? null,
            $request->address_departamento ?? null,
            $request->address_provincia ?? null,
            $request->address_distrito ?? null,
            $request->address_direccion ?? null,
        ]);

        return response()->json(['success' => true, 'message' => 'Rango de precio creado']);
    }

    public function actualizar(Request $request, $id)
    {

        $validator = Validator::make($request->all(), [
            'rango_min' => 'required|numeric|min:0',
            'rango_max' => 'required|numeric|gt:rango_min',
            'precio' => 'required|numeric|min:0',
            'Activo' => 'nullable|string|max:255',
            // Nuevas reglas de validación para los campos adicionales (ajusta según sea necesario)
            'pago_contra_entrega' => 'nullable|boolean',
            'hora_regresiva' => 'nullable|string|max:255',
            'hora_regresiva_descripcion' => 'nullable|string|max:255',
            'paqueta_medidas' => 'nullable|string|max:255',
            'paquete_dimencion' => 'nullable|numeric|min:0',
            'address_id_departamento' => 'nullable|string|max:255',
            'address_id_provincia' => 'nullable|string|max:255',
            'address_ubigueo' => 'nullable|string|max:255',
            'address_departamento' => 'nullable|string|max:255',
            'address_provincia' => 'nullable|string|max:255',
            'address_distrito' => 'nullable|string|max:255',
            'address_direccion' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }


        DB::select('CALL USP_WEB_OFERTAS_GESTION_PRECIOS_PESO(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)', [ // Se agregó un '?'
            'UPDATE',
            $id,
            $request->rango_min,
            $request->rango_max,
            $request->precio,
            $request->Activo,
            // Nuevos campos
            $request->pago_contra_entrega ?? null,
            $request->hora_regresiva ?? null,
            $request->hora_regresiva_descripcion ?? null,
            $request->paqueta_medidas ?? null,
            $request->paquete_dimencion ?? null,
            $request->address_id_departamento ?? null,
            $request->address_id_provincia ?? null,
            $request->address_ubigueo ?? null,
            $request->address_departamento ?? null,
            $request->address_provincia ?? null,
            $request->address_distrito ?? null,
            $request->address_direccion ?? null,
        ]);

        return response()->json(['success' => true, 'message' => 'Rango de precio actualizado']);
    }

    public function eliminar($id)
    {
        // Para la operación DELETE, solo se necesitan 'p_accion' y 'p_id'.
        // Los demás parámetros se pueden pasar como null.

        DB::select('CALL USP_WEB_OFERTAS_GESTION_PRECIOS_PESO(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)', [ // Se agregó un '?'
            'DELETE',
            $id,
            null, // p_rango_min
            null, // p_rango_max
            null, // p_precio
            null, // p_activo
            null, // p_pago_contra_entrega
            null, // p_hora_regresiva
            null, // p_hora_regresiva_descripcion
            null, // p_paqueta_medidas
            null, // p_paquete_dimencion
            null, // p_address_id_departamento
            null, // p_address_id_provincia
            null, // p_address_ubigueo
            null, // p_address_departamento
            null, // p_address_provincia
            null, // p_address_distrito
            null  // p_address_direccion
        ]);

        return response()->json(['success' => true, 'message' => 'Rango de precio eliminado']);
    }

    public function obtener(Request $request)
    {
        $id = $request->id_precio_peso;
        $result = DB::select('CALL USP_WEB_OFERTAS_GESTION_PRECIOS_OBTENER(?)', [$id]);
        return response()->json([
            'success' => true,
            'message' => 'Obtener registros!',
            'data' => $result
        ]);
    }

    // ==========================  IMPORTAR EXCEL PRECIOS PESO ==========================
    public function importar_excel(Request $request)
    {

        // Debug: verificar si llega el archivo
        // Log::channel('stderr')->info("Archivos recibidos: " . json_encode($_FILES));
        // Log::channel('stderr')->info("Request all: " . json_encode($request->all()));
        // Log::channel('stderr')->info("¿Tiene archivo?: " . ($request->hasFile('archivo_excel') ? 'Sí' : 'No'));

        // Validar que se haya enviado un archivo
        $validator = Validator::make($request->all(), [
            'archivo_excel' => 'required|file|mimes:xlsx,xls,csv'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Error de validación',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // Obtener el archivo
            $archivo = $request->file('archivo_excel');
            $truncate = $request->input('truncate', true); // Por defecto true para limpiar la tabla
            
            // Log::channel('stderr')->info("Archivo obtenido: " . $archivo->getClientOriginalName());

            // Importar los datos usando la clase de importación
             Excel::import(new PreciosPesoImport($truncate), $archivo);

            return response()->json([
                'success' => true,
                'message' => 'Datos importados correctamente'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al importar el archivo',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
