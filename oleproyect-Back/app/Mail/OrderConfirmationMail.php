<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class OrderConfirmationMail extends Mailable
{
    use Queueable, SerializesModels;

    public $pedido;

    public function __construct($pedido)
    {
        $this->pedido = $pedido;
    }

    public function build()
    {
       return $this->from('no-reply@capre.pe', 'Capre') // Línea agregada para definir el remitente
                    ->subject('Confirmación de tu pedido #' . $this->pedido['codigo_pedido'])
                    ->view('email.order_confirmation')
                    ->with(['pedido' => $this->pedido]);
    }
}