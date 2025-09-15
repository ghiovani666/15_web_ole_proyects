<?php

namespace App\Http\Controllers\Web;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\View;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Session;

use App\Models\EnvioDepartment;
use App\Models\EnvioDistrict;
use App\Models\EnvioShippingAgency;

use App\Models\EnvioShippingSetting;
use Illuminate\Support\Facades\DB;

class CalcularEnvioController extends Controller
{

    public function lista_distritos($idDepartamento)
    {
        $districts = DB::select('CALL USP_WEB_OPE_ENVIO_DISTRITO(?)', [$idDepartamento]);
        return response()->json($districts);
    }

    public function calcular_envio(Request $request)
    {
        $validated = $request->validate([
            'address_departamento' => 'nullable|string|max:50',
            'address_distrito' => 'nullable|string|max:50',
            'txt_peso_kilogramo' => 'nullable|numeric|min:0.001', // Cambiado a nullable
            'txt_paqueta_medidas' => 'required|string',
            'txt_paquete_dimencion' => 'required|string'
        ]);

        // Convertir kilogramos a gramos (null si no viene valor)
        $pesoEnGramos = isset($validated['txt_peso_kilogramo'])
            ? $validated['txt_peso_kilogramo']
            : null;

        $result = DB::select(
            'CALL USP_WEB_OPE_ENVIO_CALCULAR(?, ?, ?, ?, ?)',
            [
                $validated['address_departamento'],
                $validated['address_distrito'],
                $pesoEnGramos, // Puede ser null
                $validated['txt_paqueta_medidas'],
                $validated['txt_paquete_dimencion']
            ]
        );

        return response()->json($result[0]);
    }
}
