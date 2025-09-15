<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WebSlider extends Model
{
    use HasFactory;

    protected $table = 'web_slider';
    protected $primaryKey = 'id_slider';
    protected $guarded = [];
    
}