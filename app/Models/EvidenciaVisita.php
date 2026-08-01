<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EvidenciaVisita extends Model {
    protected $table = 'evidencias_visita';
    protected $primaryKey = 'ID_Evidencia';

    protected $fillable = [
        'ID_Visita',
        'Tipo_Evidencia', // Ej: 'FOTO' o 'FIRMA'
        'URL_Foto',
    ];

    // Relación inversa: Una evidencia pertenece a una visita
    public function visita() {
        return $this->belongsTo(VisitaCampo::class, 'ID_Visita', 'ID_Visita');
    }
}