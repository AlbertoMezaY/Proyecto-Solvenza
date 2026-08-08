<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetalleRuta extends Model
{
    protected $table = 'detalle_rutas';
    protected $primaryKey = 'ID_Detalle';
    
    protected $fillable = [
        'ID_Ruta',
        'ID_Cuenta',
        'ID_Usuario_Asigno',
        'Orden_Visita',
        'ID_Quita',
        'Comentarios',
        'Estado_Visita',
    ];

    public function ruta()
    {
        return $this->belongsTo(RutaDiaria::class, 'ID_Ruta', 'ID_Ruta');
    }

    public function cuenta()
    {
        return $this->belongsTo(CuentaDeuda::class, 'ID_Cuenta', 'ID_Cuenta');
    }

    /**
     * Relación 1 a N: Un detalle de ruta puede registrar una o más tentativas de visita
     */
    public function visitas()
    {
        return $this->hasMany(VisitaCampo::class, 'ID_Detalle', 'ID_Detalle');
    }
}
