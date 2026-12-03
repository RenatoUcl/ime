<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Configuracion extends Model
{
    protected $table = 'configuracion';

    protected $primaryKey = null;
    public $incrementing = false;

    protected $fillable = [
        'institucion', 
        'descripcion', 
        'objetivos', 
        'color_1', 
        'color_2', 
        'color_3', 
        'color_4', 
        'color_5', 
        'color_6', 
        'color_7', 
        'color_8', 
        'color_9', 
        'color_10', 
        'icono', 
        'logo_principal', 
        'logo_secundario', 
        'logo_terciario'
        ];


}
