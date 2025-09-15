<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use App\Models\WebAbout;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class WebAboutController extends Controller
{

    public function obtener(Request $request): JsonResponse
    {
        $id = $request->id;
        $result = DB::select('select * from web_about where id_about = ?', [$id]);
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
            'result' => WebAbout::orderBy('id_about', 'ASC')->get()
        ]);
    }

    public function actualizar(Request $request): JsonResponse
    {
        // 1. Validar los datos de entrada
        $request->validate([
            'id_about' => 'required|exists:web_about,id_about',
            'titulo' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            // 'Activo' => 'required|boolean',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $webAbout = WebAbout::find($request->id_about);

        // 2. Manejar la transacción de base de datos
        DB::beginTransaction();

        try {
            $dataToUpdate = [
                'titulo' => $request->titulo,
                'descripcion' => $request->descripcion,
                'updated_at' => now(), // Usa el helper de Laravel para la fecha y hora
                'Activo' => $request->Activo,
            ];

            // 3. Manejar la carga y eliminación de la imagen
            if ($request->hasFile('image')) {
                // Eliminar la imagen anterior si existe
                if ($webAbout->url_imagen && Storage::disk('public_imagenes')->exists($webAbout->url_imagen)) {
                    Storage::disk('public_imagenes')->delete($webAbout->url_imagen);
                }

                // Subir la nueva imagen y obtener su ruta
                $path = $request->file('image')->store('storage_/about', 'public_imagenes');
                $dataToUpdate['url_imagen'] = $path;
            }

            // 4. Actualizar el registro en la base de datos
            $webAbout->update($dataToUpdate);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Registro actualizado correctamente.',
                'result' => $webAbout,
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::channel('stderr')->error('Error al actualizar registro: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Hubo un error al actualizar el registro.',
            ], 500);
        }
    }
}
