<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EvidenciaVisita extends Model 
{
    protected $table = 'evidencias_visita';
    protected $primaryKey = 'ID_Evidencia';

    protected $fillable = [
        'ID_Visita',
        'Tipo_Evidencia',
        'URL_Foto',
    ];

    public function visita() 
    {
        return $this->belongsTo(VisitaCampo::class, 'ID_Visita', 'ID_Visita');
    }
}