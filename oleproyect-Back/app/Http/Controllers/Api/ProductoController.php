<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use App\Http\Resources\ClienteResource;
use App\Models\Producto;
use App\Models\ProductoImagen;
use App\Models\ProductoFichaTecnica;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductoController extends Controller
{

    public function obtener(Request $request): JsonResponse
    {
        $id = $request->id;
        // Log::channel('stderr')->info("Aqui".json_encode($id));
        $result = DB::select('select * from administracion_producto where id_producto = ?', [$id]);
        return response()->json([
            'success' => true,
            'message' => 'Obtener registros!',
            'result' => $result
        ]);
    }

    public function listar()
    {
        $result = DB::select('CALL USP_ADMINISTRACION_PRODUCTO_LISTAR()');
        return response()->json([
            'success' => true,
            'message' => 'Listar registros',
            'result' => $result
        ]);
    }

    public function listar_filtro(Request $request)
    {
        $result = DB::select('CALL USP_ADMINISTRACION_PRODUCTO_LISTAR_FILTRO(?)', [$request->id_producto_tipo]);
        return response()->json([
            'success' => true,
            'message' => 'Listar registros',
            'result' => $result
        ]);
    }

    public function crear(Request $request): JsonResponse
    {
        $filename = null;
        $message = null;

        //============= CODIGO DE PRODUCTO ===============
        do {
            $codigo_producto = 'P-' . Str::upper(Str::random(6));
        } while (DB::table('administracion_producto')->where('codigo_producto', $codigo_producto)->exists());

        DB::beginTransaction();

        try {
            if ($request->hasFile('pro_imagen')) {
                $file       = $request->file("pro_imagen");
                $ext        = $file->getClientOriginalExtension();
                $filename_  = time() . '.' . $ext;
                $filename   = $file->storeAs('storage_/producto_principal', $filename_, ['disk' => 'public_imagenes']);
            }

            Producto::create([
                'codigo_producto'               => $codigo_producto,
                'nombre'                        => $request->nombre,
                'descripcion'                   => ($request->descripcion !== null && $request->descripcion !== '' && $request->descripcion !== 'null') ? $request->descripcion : null,
                'precio'                        => $request->precio,
                'stock'                         => $request->stock,
                'id_producto_categoria'         => $request->id_producto_categoria,
                'id_producto_categoria_sub'     => $request->id_producto_categoria_sub == 'undefined' ? null : $request->id_producto_categoria_sub,
                'id_producto_tipo'              => $request->id_producto_tipo == 'undefined' ? null : $request->id_producto_tipo,
                'url_imagen'                    => $filename,
                'created_at'                    => date("Y-m-d H:i:s"),
                'updated_at'                    => date("Y-m-d H:i:s"),
                'Activo'                        => $request->Activo,

                'precio_old'                    => $request->precio_old,
                'peso_kilogramo'                => $request->peso_kilogramo,
                'corte_tiempo_promocion'        => $request->corte_tiempo_promocion,
                'numero_estrellas'              => $request->numero_estrellas!==null?$request->numero_estrellas:null,
                'precio_yape'                   => $request->precio_yape,

                'paqueta_medidas'               => $request->paqueta_medidas!==null?$request->paqueta_medidas:null,
                'paquete_dimencion'             => $request->paquete_dimencion!==null?$request->paquete_dimencion:null,
            ]);

            DB::commit();
            $message = 'Registro insertado';
        } catch (\Exception $e) {
            Log::channel('stderr')->info($e);
            $message = $e->getMessage();
            DB::rollback();
            // something went wrong
        }

        return response()->json([
            'success' => $message != null ? true : false,
            'message' => 'Procesos exitosos.',
            'result' => [
                'message' => $message,
            ]
        ], 200);
    }

    public function actualizar(Request $request): JsonResponse
    {

        $filename = null;
        $message = null;

        if ($request->hasFile('pro_imagen')) {
            $result = Producto::where('id_producto', $request->id_producto)->get();

            if (isset($result) && !empty($result[0]->url_imagen) && $result[0]->url_imagen != null && file_exists(public_path($result[0]->url_imagen))) { //existe
                unlink(public_path($result[0]->url_imagen));
            }

            $file = $request->file("pro_imagen");
            $ext = $file->getClientOriginalExtension();
            $filename_ = time() . '.' . $ext;
            $filename = $file->storeAs('storage_/producto_principal', $filename_, ['disk' => 'public_imagenes']);
        }

        DB::beginTransaction();

        try {
            $datos = [];

            if ($request->hasFile('pro_imagen')) {
                $datos['nombre']                            = $request->nombre;
                $datos['descripcion']                       = ($request->descripcion !== null && $request->descripcion !== '' && $request->descripcion !== 'null') ? $request->descripcion : null;
                $datos['precio']                            = $request->precio;
                $datos['stock']                             = $request->stock;
                $datos['id_producto_categoria']             = $request->id_producto_categoria;
                $datos['id_producto_categoria_sub']         = $request->id_producto_categoria_sub == 'null' ? null : $request->id_producto_categoria_sub;
                $datos['id_producto_tipo']                  = $request->id_producto_tipo == 'null' ? null : $request->id_producto_tipo;
                $datos['url_imagen']                        = $filename;
                $datos['updated_at']                        = date("Y-m-d H:i:s");
                $datos['Activo']                            = $request->Activo;
                $datos['numero_estrellas']                  = $request->numero_estrellas!==null?$request->numero_estrellas:null;
                $datos['precio_old']                        = $request->precio_old;
                $datos['peso_kilogramo']                    = $request->peso_kilogramo;
                $datos['corte_tiempo_promocion']            = $request->corte_tiempo_promocion;
                $datos['precio_yape']                       = $request->precio_yape;

                $datos['paqueta_medidas']                   = $request->paqueta_medidas!== 'null' ? $request->paqueta_medidas : null;
                $datos['paquete_dimencion']                 = $request->paquete_dimencion!== 'null' ? $request->paquete_dimencion : null;
            } else {
                $datos['nombre']                            = $request->nombre;
                $datos['descripcion']                       = ($request->descripcion !== null && $request->descripcion !== '' && $request->descripcion !== 'null') ? $request->descripcion : null;
                $datos['precio']                            = $request->precio;
                $datos['stock']                             = $request->stock;
                $datos['id_producto_categoria']             = $request->id_producto_categoria;
                $datos['id_producto_categoria_sub']         = $request->id_producto_categoria_sub == 'null' ? null : $request->id_producto_categoria_sub;
                $datos['id_producto_tipo']                  = $request->id_producto_tipo == 'null' ? null : $request->id_producto_tipo;
                $datos['updated_at']                        = date("Y-m-d H:i:s");
                $datos['Activo']                            = $request->Activo;
                $datos['numero_estrellas']                  = $request->numero_estrellas;
                $datos['precio_old']                        = $request->precio_old;
                $datos['peso_kilogramo']                    = $request->peso_kilogramo;
                $datos['corte_tiempo_promocion']            = $request->corte_tiempo_promocion;
                $datos['precio_yape']            = $request->precio_yape;

                $datos['paqueta_medidas']                   = $request->paqueta_medidas!== 'null' ? $request->paqueta_medidas : null;
                $datos['paquete_dimencion']                 = $request->paquete_dimencion!== 'null' ? $request->paquete_dimencion : null;
            }

            $id_producto = $request->input('id_producto');
            Producto::where('id_producto', $id_producto)->update($datos);

            DB::commit();
            $message = 'Se ha actualizado correctamente!';
        } catch (\Exception $e) {
            Log::channel('stderr')->info($e);
            $message = $e->getMessage();
            DB::rollback();
            // something went wrong
        }

        return response()->json([
            'success' => $message != null ? true : false,
            'message' => 'Payroll are successfully.',
            'result' => [
                'message' => $message,
            ]
        ], 200);
    }

    public function eliminar(Request $request): JsonResponse
    {
        $id = $request->input('id');
        $result = Producto::where('id_producto', $id)->delete();

        return response()->json([
            'success' => true,
            'message' => 'Registro eliminado!',
            'result'  => $result
        ]);
    }

    public function listar_imagen(Request $request): JsonResponse
    {
        $result = DB::select('CALL USP_ADMINISTRACION_PRODUCTO_LISTAR_IMAGEN(?)', [$request->id_producto]);
        return response()->json([
            'success' => true,
            'message' => 'Listar registros',
            'result' => $result
        ]);
    }



    public function actualizar_imagen_orden(Request $request): JsonResponse
    {
        $message = null;
        //Log::channel('stderr')->info($request->hasFile('image'));
        //  Log::channel('stderr')->info("Aqui".json_encode($request->all()));
        DB::beginTransaction();
        try {
            $items = $request->input('items'); // o $request->items

            foreach ($items as $item) {
                DB::table('administracion_producto_imagen')
                    ->where('id_producto_imagen', $item['id_producto_imagen'])
                    ->update(['orden' => $item['orden']]);
            }

            DB::commit();
            $message = 'Procesos exitosos.';
        } catch (\Exception $e) {
            Log::channel('stderr')->info($e);
            DB::rollback();
            // something went wrong
        }

        return response()->json([
            'success' => $message != null ? true : false,
            'message' => 'Mesaje de procesos exitosos.',
            'result' => [
                'message' => $message,
            ]
        ], 200);
    }

    public function eliminar_imagen(Request $request): JsonResponse
    {
        $dataResult = ProductoImagen::where('id_producto_imagen', $request->id_producto_imagen)->get();

        if (!empty($dataResult[0]->url_imagen)) { //existe
            unlink(public_path($dataResult[0]->url_imagen));
        }

        DB::beginTransaction();
        try {
            $result = ProductoImagen::where('id_producto_imagen', $request->id_producto_imagen)->delete();
            DB::commit();
        } catch (\Exception $e) {
            Log::channel('stderr')->info($e);
            DB::rollback();
            // something went wrong
        }
        return response()->json([
            'success' => true,
            'message' => 'Registro eliminado!',
            'result'  => $result
        ]);
    }



    public function actualizar_ficha_tecnica(Request $request): JsonResponse
    {

        DB::beginTransaction();

        try {
            $id_producto = $request->input('id_producto');
            $titulo1 = $request->input('titulo1');
            $titulo2 = $request->input('titulo2');
            $editorValue1 = $request->input('editorValue1');
            $editorValue2 = $request->input('editorValue2');
            $Activo = $request->input('Activo', true);

            $dataResult = ProductoFichaTecnica::where('id_producto', $id_producto)->get();

            if (!empty($dataResult[0]->id_producto)) { // Existe - entonces actualiza

                // Actualizar primera ficha (orden 1)
                DB::table('administracion_producto_ficha_tecnica')
                    ->where('id_producto', $id_producto)
                    ->where('orden', 1)
                    ->update([
                        'titulo' => $titulo1,
                        'descripcion' => $editorValue1,
                        'Activo' => $Activo,
                        'updated_at' => now()
                    ]);

                // Procesar segunda ficha (orden 2) - Ficha personalizada
                if ($editorValue2 && is_array($editorValue2)) {
                    $caracteristicas_array = isset($editorValue2['caracteristicas']) ?
                        json_encode($editorValue2['caracteristicas']) : null;

                    $nuevo_titulo = isset($editorValue2['titulo']) ? $editorValue2['titulo'] : $titulo2;
                    $nueva_descripcion = isset($editorValue2['descripcion']) ? $editorValue2['descripcion'] : '';

                    DB::table('administracion_producto_ficha_tecnica')
                        ->where('id_producto', $id_producto)
                        ->where('orden', 2)
                        ->update([
                            'titulo' => $titulo2,
                            // 'descripcion' => $nueva_descripcion,
                            'nuevo_caracteristicas' => $caracteristicas_array,
                            'nuevo_titulo' => $nuevo_titulo,
                            'nuevo_descripcion' => $nueva_descripcion,
                            'Activo' => $Activo,
                            'updated_at' => now()
                        ]);
                }

                $result = "Actualizado correctamente!";
            } else { // No existe - entonces crea

                // Crear primera ficha (orden 1)
                ProductoFichaTecnica::create([
                    'id_producto'      => $id_producto,
                    'titulo'           => $titulo1,
                    'descripcion'      => $editorValue1,
                    'orden'            => 1,
                    'Activo'           => $Activo,
                    'created_at'       => now(),
                    'updated_at'       => now(),
                ]);

                // Crear segunda ficha (orden 2) - Ficha personalizada
                $caracteristicas_array = null;
                $nuevo_titulo = $titulo2;
                $nueva_descripcion = '';

                if ($editorValue2 && is_array($editorValue2)) {
                    $caracteristicas_array = isset($editorValue2['caracteristicas']) ?
                        json_encode($editorValue2['caracteristicas']) : null;

                    $nuevo_titulo = isset($editorValue2['titulo']) ? $editorValue2['titulo'] : $titulo2;
                    $nueva_descripcion = isset($editorValue2['descripcion']) ? $editorValue2['descripcion'] : '';
                }

                ProductoFichaTecnica::create([
                    'id_producto'      => $id_producto,
                    'titulo'           => $titulo2,
                    // 'descripcion'      => $nueva_descripcion,
                    'nuevo_caracteristicas' => $caracteristicas_array,
                    'nuevo_titulo'     => $nuevo_titulo,
                    'nuevo_descripcion' => $nueva_descripcion,
                    'orden'            => 2,
                    'Activo'           => $Activo,
                    'created_at'       => now(),
                    'updated_at'       => now(),
                ]);

                $result = "Se registró correctamente!";
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Operación completada correctamente',
                'result'  => $result
            ]);
        } catch (\Exception $e) {
            Log::channel('stderr')->error('Error en actualizar_ficha_tecnica: ' . $e->getMessage());
            Log::channel('stderr')->error($e->getTraceAsString());

            DB::rollback();

            return response()->json([
                'success' => false,
                'message' => 'Error al procesar la solicitud: ' . $e->getMessage(),
                'result'  => 'Error'
            ], 500);
        }
    }

    public function obtener_ficha_tecnica(Request $request): JsonResponse
    {
        $id_producto = $request->id_producto;
        $result = DB::select('select * from administracion_producto_ficha_tecnica where id_producto = ? ORDER BY orden ASC', [$id_producto]);
        return response()->json([
            'success' => true,
            'message' => 'Obtener registros!',
            'result' => $result
        ]);
    }

    public function obtener_imagen(Request $request): JsonResponse
    {
        $id = $request->id;
        $result = DB::select('select * from administracion_producto_imagen where id_producto_imagen = ?', [$id]);
        return response()->json([
            'success' => true,
            'message' => 'Obtener registros!',
            'result' => $result
        ]);
    }

    //=========== GALERIA DE FOTOS ==================
    public function listar_fotos(Request $request): JsonResponse
    {
        $result = DB::select('CALL USP_ADMINISTRACION_PRODUCTO_LISTAR_FOTOS(?)', [$request->id_producto]);
        return response()->json([
            'success' => true,
            'message' => 'Listar registros',
            'result' => $result
        ]);
    }

    public function eliminar_fotos(Request $request): JsonResponse
    {
        $dataResult = DB::table('administracion_producto_fotos')->where('id_producto_foto', $request->id_producto_foto)->get();

        if (!empty($dataResult[0]->url_imagen)) { //existe
            unlink(public_path($dataResult[0]->url_imagen));
        }

        DB::beginTransaction();
        try {
            DB::table('administracion_producto_fotos')->where('id_producto_foto', $request->id_producto_foto)->delete();
            DB::commit();
        } catch (\Exception $e) {
            Log::channel('stderr')->info($e);
            DB::rollback();
            // something went wrong
        }
        return response()->json([
            'success' => true,
            'message' => 'Registro eliminado!',
            'result'  => []
        ]);
    }


    public function crear_fotos(Request $request): JsonResponse
    {

        // Log::channel('stderr')->info("Aqui3".json_encode($filename));
        $filename = null;
        $message = null;

        if ($request->hasFile('image')) {
            $file = $request->file("image");
            $ext = $file->getClientOriginalExtension();
            $filename_ = time() . '.' . $ext;
            $filename = $file->storeAs('storage_/producto_principal_fotos', $filename_, ['disk' => 'public_imagenes']);
        }
        DB::beginTransaction();

        try {

            $id_producto = $request->input('id_producto');
            DB::select('CALL USP_ADMINISTRACION_PRODUCTO_CREAR_FOTOS(?,?)', [
                $id_producto,
                $filename,
            ]);

            DB::commit();
            $message = 'Registro insertado';
        } catch (\Exception $e) {
            Log::channel('stderr')->info($e);
            $message = $e->getMessage();
            DB::rollback();
            // something went wrong
        }

        return response()->json([
            'success' => $message != null ? true : false,
            'message' => 'Procesos exitosos.',
            'result' => [
                'message' => $message,
            ]
        ], 200);
    }


    public function actualizar_foto_orden(Request $request): JsonResponse
    {
        $message = null;
        DB::beginTransaction();
        try {
            $items = $request->input('items'); // o $request->items

            foreach ($items as $item) {
                DB::table('administracion_producto_fotos')
                    ->where('id_producto_foto', $item['id_producto_foto'])
                    ->update(['orden' => $item['orden']]);
            }

            DB::commit();
            $message = 'Procesos exitosos.';
        } catch (\Exception $e) {
            Log::channel('stderr')->info($e);
            DB::rollback();
            // something went wrong
        }

        return response()->json([
            'success' => $message != null ? true : false,
            'message' => 'Mesaje de procesos exitosos.',
            'result' => [
                'message' => $message,
            ]
        ], 200);
    }

    //================  LISTA DE SUBIMAGENES  DE PRODUCTOS    ==================
    public function crear_imagen(Request $request): JsonResponse
    {
        //Log::channel('stderr')->info($request->hasFile('image'));
        $filename = null;
        $message = null;
        //============= CODIGO DE SUB PRODUCTO ===============
        do {
            $codigo_producto = 'S-' . Str::upper(Str::random(6));
        } while (DB::table('administracion_producto_imagen')->where('codigo_producto', $codigo_producto)->exists());

        if ($request->hasFile('image')) {
            $file = $request->file("image");
            $ext = $file->getClientOriginalExtension();
            $filename_ = time() . '.' . $ext;
            $filename = $file->storeAs('storage_/producto_principal_imagen', $filename_, ['disk' => 'public_imagenes']);
        }

        DB::beginTransaction();

        try {

            $id_producto = $request->input('id_producto');
            DB::select('CALL USP_ADMINISTRACION_PRODUCTO_CREAR_IMAGEN(?,?,?, ?,?,?,?,? ,?,?,?,?,?)', [
                $id_producto,
                $filename,
                $request->input('Activo'),

                $request->titulo,
                $request->precio,
                $request->descripcion,

                $codigo_producto,
                $request->stock,
                $request->precio_old,
                $request->peso_kilogramo,
                $request->corte_tiempo_promocion,

                $request->numero_estrellas,
                $request->precio_yape,

            ]);

            DB::commit();
            $message = 'Registro insertado';
        } catch (\Exception $e) {
            Log::channel('stderr')->info($e);
            $message = $e->getMessage();
            DB::rollback();
            // something went wrong
        }

        return response()->json([
            'success' => $message != null ? true : false,
            'message' => 'Procesos exitosos.',
            'result' => [
                'message' => $message,
            ]
        ], 200);
    }


    public function actualizar_subproducto(Request $request): JsonResponse
    {
        // Log::channel('stderr')->info("Aqui3" . json_encode($request->all()));
        // Log::channel('stderr')->info($request->hasFile('image'));
        $filename = null;
        $message = null;
        if ($request->hasFile('pro_imagen')) {
            $result = DB::table('administracion_producto_imagen')->where('id_producto_imagen', $request->id_producto_imagen)->get();

            if (isset($result) && !empty($result[0]->url_imagen) && $result[0]->url_imagen != null && file_exists(public_path($result[0]->url_imagen))) { //existe
                unlink(public_path($result[0]->url_imagen));
            }

            $file = $request->file("pro_imagen");
            $ext = $file->getClientOriginalExtension();
            $filename_ = time() . '.' . $ext;
            $filename = $file->storeAs('storage_/producto_principal_imagen', $filename_, ['disk' => 'public_imagenes']);
        }

        DB::beginTransaction();

        try {
            $datos = [];

            if ($request->hasFile('pro_imagen')) {
                $datos['titulo']                = $request->titulo;
                $datos['precio']                = $request->precio;
                $datos['stock']                 = $request->stock;
                $datos['descripcion']           = $request->descripcion;
                $datos['url_imagen']            = $filename;

                $datos['updated_at']            = date("Y-m-d H:i:s");
                $datos['Activo']                = $request->Activo;
                $datos['numero_estrellas']      = $request->numero_estrellas;
                $datos['precio_old']            = $request->precio_old;
                $datos['peso_kilogramo']            = $request->peso_kilogramo;
                $datos['corte_tiempo_promocion']            = $request->corte_tiempo_promocion;
                $datos['precio_yape']            = $request->precio_yape;
            } else {
                $datos['titulo']                = $request->titulo;
                $datos['precio']                = $request->precio;
                $datos['stock']                 = $request->stock;
                $datos['descripcion']           = $request->descripcion;

                $datos['updated_at']            = date("Y-m-d H:i:s");
                $datos['Activo']                = $request->Activo;
                $datos['numero_estrellas']      = $request->numero_estrellas;
                $datos['precio_old']            = $request->precio_old;
                $datos['peso_kilogramo']            = $request->peso_kilogramo;
                $datos['corte_tiempo_promocion']            = $request->corte_tiempo_promocion;
                $datos['precio_yape']            = $request->precio_yape;
            }

            $id_producto_imagen = $request->input('id_producto_imagen');
            DB::table('administracion_producto_imagen')->where('id_producto_imagen', $id_producto_imagen)->update($datos);

            DB::commit();
            $message = 'Se ha actualizado correctamente!';
        } catch (\Exception $e) {
            Log::channel('stderr')->info($e);
            $message = $e->getMessage();
            DB::rollback();
            // something went wrong
        }

        return response()->json([
            'success' => $message != null ? true : false,
            'message' => 'Payroll are successfully.',
            'result' => [
                'message' => $message,
            ]
        ], 200);
    }


    public function crear_imagen_HtmlEditor(Request $request)
    {


        // // 1. Validación (MUY IMPORTANTE)
        // $request->validate([
        //     'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048', // max: 2MB
        // ]);

        // 2. Obtener el archivo del request
        // 'image' es la clave que usaste en formData.append('image', file, file.name);
        if ($request->hasFile('image')) {
            $image = $request->file('image');

            // 3. Generar un nombre único para el archivo (opcional pero recomendado)
            // Esto evita colisiones de nombres si dos usuarios suben un archivo con el mismo nombre.


            // Debug: ver qué está llegando
            // dd($request->all(), $request->file('imagen'));
            // Log::channel('stderr')->info("Aqui31" .   $image->getClientOriginalName());



            // O si quieres mantener el nombre original pero con un prefijo/sufijo para unicidad:
            // $originalFilename = pathinfo($image->getClientOriginalName(), PATHINFO_FILENAME);
            // $filename = $originalFilename . '_' . time() . '.' . $image->getClientOriginalExtension();

            // 4. Mover el archivo a storage
            // Por defecto, esto lo guardará en storage/app/public/images/
            // Asegúrate de haber ejecutado `php artisan storage:link` para hacer la carpeta `public` accesible públicamente

            //=========> PENDIENTE PARA EL CASO DE PRIVADSO: 
            // $filename = time() . '_' . Str::random(10) . '.' . $image->getClientOriginalExtension();
            //$path = $image->storeAs('public/ckeditor', $filename);

            $file       = $request->file("image");
            $ext        = $file->getClientOriginalExtension();
            $filename_  = time() . '.' . $ext;

            $filename   = $file->storeAs('storage_/ckeditor', $filename_, ['disk' => 'public_imagenes']);

            // También puedes usar solo store(), que generará un nombre hash y lo guardará en la ruta especificada:
            // $path = $image->store('public/images'); // El nombre del archivo será un hash, ej. 'hash.png'
            // Si usas store(), puedes obtener el nombre del archivo así: $filename = basename($path);

            // 5. Opcional: Guardar la información en la base de datos
            // Por ejemplo, si tienes un modelo Image:
            // Image::create([
            //     'name' => $filename,
            //     'path' => Storage::url($path), // Obtener la URL pública
            //     'user_id' => auth()->id(), // Si el usuario está autenticado
            // ]);

            // 6. Devolver una respuesta JSON con la URL de la imagen
            return response()->json([
                'filename' => $filename_,
                // 'url' => Storage::url($path), // Genera la URL pública para acceder a la imagen
                'url' => $filename,

                'message' => 'Imagen subida con éxito',
            ], 200);
        }

        // Si por alguna razón no se encontró el archivo
        return response()->json([
            'message' => 'No se encontró el archivo de imagen.',
        ], 400);
    }


    public function obtener_dimension_producto()
    {
        $result = DB::select('CALL USP_ADMINISTRACION_PRODUCTO_OBTENER_DIMENSION()');
        return response()->json([
            'success' => true,
            'message' => 'Listar registros',
            'result' => $result
        ]);
    }
}
