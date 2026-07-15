<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CatalogoEstatus extends Model
{
    protected $table = 'catalogo_estatus';
    protected $primaryKey = 'ID_Estatus';
    protected $fillable = ['Nombre_Estatus', 'Etapa'];
}