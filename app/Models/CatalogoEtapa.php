<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CatalogoEtapa extends Model
{
    protected $table = 'catalogo_etapas';
    protected $primaryKey = 'ID_Etapa';

    protected $fillable = [
        'Nombre_Etapa',
    ];

    /**
     * Relación 1 a N: Una etapa tiene muchos estatus
     */
    public function estatuses()
    {
        return $this->hasMany(CatalogoEstatus::class, 'ID_Etapa', 'ID_Etapa');
    }
}