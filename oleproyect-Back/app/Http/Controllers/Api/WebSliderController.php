<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use App\Models\WebSlider;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class WebSliderController extends Controller
{

    public function obtener(Request $request) : JsonResponse
    {
        $id = $request->id;
        $result = DB::select('select * from web_slider where id_slider = ?', [$id]);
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
            'result' => WebSlider::orderBy('id_slider', 'ASC')->get()
        ]);
    }



    public function actualizar(Request $request): JsonResponse
    {
        // Obtener el slider actual antes de cualquier operación de archivo o actualización
        $slider = WebSlider::find($request->id_slider);

        if (!$slider) {
            return response()->json([
                'success' => false,
                'message' => 'Slider no encontrado.',
            ], 404);
        }

        if ($request->hasFile('image')) {
            // Eliminar la imagen antigua si existe
            if (!empty($slider->url_imagen)) {
                // Usamos Storage::disk('public_imagenes') para la eliminación
                // Asegúrate de que 'public_imagenes' esté configurado correctamente en config/filesystems.php
                if (Storage::disk('public_imagenes')->exists($slider->url_imagen)) {
                    Storage::disk('public_imagenes')->delete($slider->url_imagen);
                } else {
                    Log::warning("Archivo no encontrado para eliminar: " . $slider->url_imagen, ['userId' => $request->userId ?? 'N/A']);
                }
            }

            // Subir la nueva imagen
            $file = $request->file("image");
            $ext = $file->getClientOriginalExtension();
            $filename_ = time() . '.' . $ext;
            // Almacenar en el disco 'public_imagenes' dentro del subdirectorio 'slider'
            // El método storeAs devolverá la ruta relativa al disco (ej: storage_/slider/1746787295.webp)
            $filename = $file->storeAs('storage_/slider', $filename_, ['disk' => 'public_imagenes']);

            // Actualizar la URL de la imagen en el modelo
            $slider->url_imagen = $filename;
        }

        DB::beginTransaction();

        try {
            // Actualizar los demás campos del slider
            $slider->titulo = $request->titulo;
            $slider->descripcion = $request->descripcion;
            $slider->updated_at = date("Y-m-d H:i:s");
            $slider->Activo = $request->Activo;
            $slider->save(); // Guarda los cambios en el modelo

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Registro actualizado',
                'result' => $slider // Retorna el modelo actualizado
            ]);
        } catch (\Exception $e) {
            DB::rollback();
            Log::error("Error al actualizar el slider: " . $e->getMessage(), ['exception' => $e, 'userId' => $request->userId ?? 'N/A']);

            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar el registro.',
                'error' => $e->getMessage()
            ], 500); // Retorna un código de estado 500 para errores del servidor
        }
    }

}