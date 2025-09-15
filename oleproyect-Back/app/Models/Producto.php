<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    use HasFactory;

    protected $table = 'administracion_producto';
    protected $primaryKey = 'id_producto';
    protected $guarded = [];
    
    public function ofertasDelDia()
    {
        return $this->hasMany(OfertaDelDia::class, 'id_producto');
    }

}