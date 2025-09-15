<?php

namespace App\Http\Controllers\Web;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Session;


class ContactoController  extends Controller {

    public function web_contact() {
        return view('web.pages.web_contact');
    }
    public function submitForm(Request $request)
{
    // Validar los datos del formulario
    $request->validate([
        'txt_nombre'    => 'required|string|max:100',
        'txt_email'     => 'required|email',
        'txt_asunto'    => 'required|string|max:150',
        'txt_mensaje'   => 'required|string|max:2000',
    ]);

    // Enviar el correo al administrador
    Mail::send('email.formContacto', [
        'txt_nombre'    => $request->input('txt_nombre'),
        'txt_telefono'  => $request->input('txt_telefono'),
        'txt_email'     => $request->input('txt_email'),
        'txt_asunto'    => $request->input('txt_asunto'),
        'txt_mensaje'   => $request->input('txt_mensaje'),
    ], function ($message) use ($request) {
        $message->to('capreperu@gmail.com'); // Email de destino
        $message->subject('Nuevo mensaje de contacto');
        $message->replyTo($request->input('txt_email'), $request->input('txt_nombre')); // Añade esta línea
    });

    return redirect()->back()->with('success', '¡Mensaje enviado correctamente!');
}
}