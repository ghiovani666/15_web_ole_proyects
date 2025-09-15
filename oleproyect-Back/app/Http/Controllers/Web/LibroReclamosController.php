<?php

namespace App\Http\Controllers\Web;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Session;
use Illuminate\Support\Facades\Storage;



class LibroReclamosController  extends Controller
{

    public function web_libro_reclamos()
    {
        return view('web.pages.web_libro_reclamos');
    }

    public function web_libro_reclamos_enviar(Request $request)
    {
        // 1. Validación de datos (sin requerir uploaded_file)
        $validated = $request->validate([
            'document_type' => 'required|in:DNI,RUC,CE',
            'document_number' => 'required|string|max:20',
            'business_name' => 'nullable|string|max:100',
            'first_name' => 'required|string|max:50',
            'last_name_father' => 'required|string|max:50',
            'last_name_mother' => 'nullable|string|max:50',
            'phone' => 'required|string|max:15',
            'email' => 'required|email|max:100',
            'department' => 'required|string|max:50',
            'province' => 'required|string|max:50',
            'district' => 'required|string|max:50',
            'address' => 'required|string|max:200',
            'request_type' => 'required|in:complaint,claim',
            'request_details' => 'required|string',
            'uploaded_file.*' => 'sometimes|file|max:5120|mimes:png,jpeg,jpg,docx,doc,pdf', // Cambiado a 'sometimes'
        ], [
            'uploaded_file.*.max' => 'Cada archivo no debe exceder los 5MB',
            'uploaded_file.*.mimes' => 'Solo se permiten archivos PNG, JPEG, JPG, DOCX, DOC o PDF'
        ]);

        // 2. Procesar archivos adjuntos (si existen)
        $archivosAdjuntos = [];
        if ($request->hasFile('uploaded_file')) {
            foreach ($request->file('uploaded_file') as $archivo) {
                if ($archivo->isValid()) {
                    $nombreArchivo = time() . '_' . $archivo->getClientOriginalName();
                    $ruta = $archivo->storeAs('public/reclamos', $nombreArchivo);

                    $archivosAdjuntos[] = [
                        'nombre_original' => $archivo->getClientOriginalName(),
                        'ruta' => Storage::url($ruta),
                        'tamanio' => $archivo->getSize(),
                        'mime_type' => $archivo->getMimeType()
                    ];
                }
            }
        }

        // 3. Insertar datos en la tabla
        $idReclamo = DB::table('web_reclamos')->insertGetId([
            'tipo_documento' => $validated['document_type'],
            'numero_documento' => $validated['document_number'],
            'razon_social' => $validated['business_name'] ?? null,
            'nombres' => $validated['first_name'],
            'apellido_paterno' => $validated['last_name_father'],
            'apellido_materno' => $validated['last_name_mother'] ?? null,
            'telefono' => $validated['phone'],
            'email' => $validated['email'],
            'departamento' => $validated['department'],
            'provincia' => $validated['province'],
            'distrito' => $validated['district'],
            'direccion' => $validated['address'],
            'tipo_solicitud' => $validated['request_type'],
            'detalles_solicitud' => $validated['request_details'],
            'archivos_adjuntos' => !empty($archivosAdjuntos) ? json_encode($archivosAdjuntos) : null,
            'ip_cliente' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'fecha_registro' => now(),
            'created_at' => now(),
            'updated_at' => now()
        ]);

        // 4. Enviar notificación por correo
        $datosCorreo = [
            'tipo_documento' => $validated['document_type'],
            'numero_documento' => $validated['document_number'],
            'nombres' => $validated['first_name'],
            'apellidos' => $validated['last_name_father'] . ' ' . ($validated['last_name_mother'] ?? ''),
            'razon_social' => $validated['business_name'] ?? 'No especificada',
            'telefono' => $validated['phone'],
            'email' => $validated['email'],
            'departamento' => $validated['department'],
            'provincia' => $validated['province'],
            'distrito' => $validated['district'],
            'direccion' => $validated['address'],
            'tipo_solicitud' => $validated['request_type'] == 'complaint' ? 'Queja' : 'Reclamo',
            'detalles_solicitud' => $validated['request_details'],
            'numero_reclamo' => 'REC-' . $idReclamo,
            'fecha_registro' => now()->format('d/m/Y H:i:s'),
            'archivos_adjuntos' => $archivosAdjuntos
        ];

        try {
            Mail::send('email.nuevo_reclamo', $datosCorreo, function ($message) use ($validated, $idReclamo, $archivosAdjuntos) {
                $message->to('ventas@capre.pe')
                    ->subject('Nuevo ' . ($validated['request_type'] == 'complaint' ? 'Queja' : 'Reclamo') . ' registrado - REC-' . $idReclamo);

                // Adjuntar archivos si existen
                if (!empty($archivosAdjuntos)) {
                    foreach ($archivosAdjuntos as $archivo) {
                        $rutaArchivo = str_replace('storage/', 'app/public/', $archivo['ruta']);
                        $message->attach(storage_path($rutaArchivo), [
                            'as' => $archivo['nombre_original'],
                            'mime' => $archivo['mime_type']
                        ]);
                    }
                }
            });
        } catch (\Exception $e) {
            Log::error('Error al enviar email de reclamo: ' . $e->getMessage());
        }

        // 5. Redireccionar con éxito
        return redirect()->back()->with([
            'success_reclamo' => 'Reclamo registrado exitosamente',
            'numero_reclamo' => 'REC-' . $idReclamo
        ]);
    }
}
