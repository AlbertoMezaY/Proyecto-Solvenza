<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CatalogoEstatus extends Model
{
    protected $table = 'catalogo_estatus';
    protected $primaryKey = 'ID_Estatus';
    
    protected $fillable = [
        'Nombre_Estatus', 
        'ID_Etapa', 
        'Descripcion_Accion'
    ];

    public function etapa()
    {
        return $this->belongsTo(CatalogoEtapa::class, 'ID_Etapa', 'ID_Etapa');
    }
}