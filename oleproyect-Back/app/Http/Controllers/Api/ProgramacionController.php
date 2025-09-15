<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use App\Models\Programacion;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromCollection;
use App\Exports\ReporteProgramacionExport;
use Maatwebsite\Excel\Facades\Excel;

//use App\Exports\UsersExport;

class ProgramacionController extends Controller
{

    use Exportable;
    public function obtener(Request $request) : JsonResponse
    {
        $id = $request->id;
        $result = DB::select('CALL USP_ADMINISTRACION_PROGRAMACION_OBTENER(?)', [$id]);
        return response()->json([
            'success' => true,
            'message' => 'Obtener registros!',
            'result' => $result
        ]);
    }
    
    public function listar()
    {
        $result = DB::select('CALL USP_ADMINISTRACION_PROGRAMACION_LISTAR()');
        return response()->json([
            'success' => true,
            'message' => 'Listar registros',
            'result' => $result
        ]);
    }

    public function crear(Request $request) : JsonResponse
    {
        // Log::channel('stderr')->info($request->Activo);
        $result = DB::select('call USP_ADMINISTRACION_PROGRAMACION_CREAR(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)',[
            $request->id_cliente,
            $request->id_vendedor,
            $request->id_forma_pago,
            $request->id_comprobante,
            $request->id_diseno,

            $request->fecha,
            $request->dia,
            $request->hora,
            $request->v_guia,
            $request->v_real,

            $request->v_carga,
            $request->ubicacion,
            $request->comentario,
            $request->id_tipo_bomba,
            $request->Activo
        ]); 

        return response()->json([
            'success' => true,
            'message' => 'Registro insertado',
            'result' =>  $result
        ]);
    }

    public function actualizar(Request $request) : JsonResponse
    {
         $result = DB::select('call USP_ADMINISTRACION_PROGRAMACION_ACTUALIZAR(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)',[
                    $request->id_pedido,
                    $request->id_programacion,

                    $request->id_cliente,
                    $request->id_vendedor,
                    $request->id_forma_pago,
                    $request->id_comprobante,
                    $request->id_diseno,

                    $request->fecha,
                    $request->dia,
                    $request->hora,
                    $request->v_guia,
                    $request->v_real,
                    
                    $request->v_carga,
                    $request->ubicacion,
                    $request->comentario,
                    $request->id_tipo_bomba,
                    $request->Activo
                ]); 
 
        return response()->json([
            'success' => true,
            'message' => 'Registro actualizado',
            'result'  => $result
        ]);
    }

    public function eliminar(Request $request) : JsonResponse
    {
        $id_pedido = $request->input('id_pedido');
        $id_programacion = $request->input('id_programacion');
        $result = DB::select('CALL USP_ADMINISTRACION_PROGRAMACION_ELIMINAR(?,?)', [$id_pedido,$id_programacion]);

        return response()->json([
            'success' => true,
            'message' => 'Registro eliminado!',
            'result'  => $result
        ]);
    }

    protected function descargar_reporte()
    {
        // $myFile = Excel::download(new ReporteProgramacionExport, 'reporte_programacion.xlsx');
        // $response = array(
        //     'fileName' => "jorge.xlsx", 
        //     'fileBase64' => "data:application/vnd.openxmlformats-officedocument.spreadsheetml.sheet;base64," . base64_encode($myFile), 
        // );

        // return response()->json($response);
        // $location = storage_path() .'/fresh_data_658954.xlsx';
        // return $location;
        $random = rand(100000, 999999);
        $fileName = 'fresh_data_'.$random.'.xlsx';
        //Excel::store(new ReporteProgramacionExport, $fileName, 'real_public');
         return response()->json(['file' => $fileName, 'path' => 'http://' . $_SERVER['HTTP_HOST'] .'/'. $fileName]);


        //  Excel::store(new ReporteProgramacionExport, 'exports/reporte_programacion.xlsx');
                 // $data = [
        //     'succes' => true,
        //     'path' => ['http://' . $_SERVER['HTTP_HOST'] . '/exports/reporte_programacion.xlsx']
        //   ];

        // return $data;
        //  $filename = 'list_users_' . time();
        // $builderview = $this->builderview($this->listar(), 'export');
        // return $this->BuilderExport($builderview, $filename, 'xlsx', 'exports');

    }

    
  protected function builderview($user_list_query, $type = '')
  {
    $posicion = 0;
    foreach ($user_list_query as $query) {
        if (is_array($query) || is_object($query))
        {
            foreach ($query as  $value) {
          
                if(isset($value[0]->RowIndex) && is_object($value[0]))
                    {
                        foreach ($value as $query3) {
                            $builderview[$posicion]['Id'] = $query3->id_pedido;
                            $builderview[$posicion]['First Name'] = $query3->nombre;
                            $posicion++;
                             
                          }
                    }
            }
        }
    }
    if (!isset($builderview)) {
      $builderview = [];
    }

    return $builderview;
  }

  
    protected function BuilderExport($array, string $namefile, $format, $location)
    {
            //return Excel::download(new UsersExport, 'users.xlsx');
        /*
        return  Excel::download('Customer Data', function($excel) use ($array){
            $excel->setTitle('Customer Data');
            $excel->sheet('Customer Data', function($sheet) use ($array){
            $sheet->fromArray($array, null, 'A1', false, false);
            });
        })->download('xlsx');
        */
    }

    public function listar_filtrar(Request $request)
    {
        // Log::channel('stderr')->info('test1=> '.$request->Activo);
        $result = DB::select('CALL USP_ADMINISTRACION_PROGRAMACION_LISTAR_FILTRAR(?,?,?);', [
            $request->FechaInicio,
            $request->FechaFin,
            $request->Activo
        ]);    
        return response()->json([
            'success' => true,
            'message' => 'Listar registros filtrados',
            'result' => $result
        ]);
    }

    protected function descargar_reporte_programacion(Request $request)
    {
        //Log::channel('stderr')->info('test2 => '.$request->Activo);
         //$random = rand(100000, 999999);
        //$fileName = 'reporte_programacion_'.$random.'.xlsx';

        //=========== SE COMENTO EN EL FILE SISTEMA EL PERSONALIZADO: 
        // config\filesystems.php  (real_public)
        /*
        $fileName = 'reporte_programacion.xlsx';
        Excel::store(new ReporteProgramacionExport($request->FechaInicio,$request->FechaFin,$request->Activo), $fileName, 'real_public');
        return response()->json(['file' => $fileName, 'path' => 'http://' . $_SERVER['HTTP_HOST'] .'/'. $fileName]);
        */
        
        $fileName = 'reportes/reporte_programacion.xlsx';
        Excel::store(new ReporteProgramacionExport($request->FechaInicio,$request->FechaFin,$request->Activo), $fileName);
        $file = Storage::get($fileName);

        if ($file) {
            $fileLink = 'data:application/vnd.ms-excel;base64,' . base64_encode($file);
            // @chmod(Storage::disk('local')->path($filename), 0755);
            // @unlink(Storage::disk('local')->path($filename));
            }
   
        return response()->json([
            'success' => true,
            'message' => 'Payroll are successfully exported.',
            'result' => [
                'fileName' => 'reporte_programacion.xlsx',
                'fileBase64' => $fileLink,
            ]
        ],200);

    }

}


