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
        'Orden_Visita',
        'Estado_Visita',
    ];

    // Relación de regreso a la Ruta
    public function ruta()
    {
        return $this->belongsTo(RutaDiaria::class, 'ID_Ruta', 'ID_Ruta');
    }

    // Relación hacia la Cuenta de Deuda
    public function cuenta()
    {
        return $this->belongsTo(CuentaDeuda::class, 'ID_Cuenta', 'ID_Cuenta');
    }
}
