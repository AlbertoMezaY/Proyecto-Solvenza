<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VisitaCampo extends Model
{
    protected $table = 'visitas_campo';
    protected $primaryKey = 'ID_Visita';

    // Desactivar timestamps automáticos si tu tabla no tiene created_at y updated_at
    public $timestamps = false;

    // Columnas que coinciden exactamente con la tabla de la BD
    protected $fillable = [
        'ID_Ruta',
        'ID_Cuenta',
        'ID_Direccion',
        'Resultado',
        'URL_Firma_Digital',
        'Observaciones',
        'Latitud_Captura',
        'Longitud_Captura'
    ];

    /**
     * Relación 1 a N: Una visita puede tener múltiples fotos de evidencia
     */
    public function evidencias()
    {
        return $this->hasMany(EvidenciaVisita::class, 'ID_Visita', 'ID_Visita');
    }

    /**
     * Relación pertenencia a Ruta
     */
    public function ruta()
    {
        return $this->belongsTo(RutaDiaria::class, 'ID_Ruta', 'ID_Ruta');
    }

    /**
     * Relación pertenencia a Cuenta de Deuda
     */
    public function cuenta()
    {
        return $this->belongsTo(CuentaDeuda::class, 'ID_Cuenta', 'ID_Cuenta');
    }
}
