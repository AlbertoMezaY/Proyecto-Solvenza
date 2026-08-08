<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RutaDiaria extends Model 
{
    protected $table = 'rutas_diarias';
    protected $primaryKey = 'ID_Ruta';
    
    protected $fillable = [
        'ID_Usuario_Campo', 
        'Fecha_Asignacion', 
        'ID_Estatus',
        'Estado_Ruta'
    ];

    /**
     * Relación 1 a N: Una ruta tiene múltiples items asignados (detalles)
     */
    public function detalles()
    {
        return $this->hasMany(DetalleRuta::class, 'ID_Ruta', 'ID_Ruta');
    }

    /**
     * Relación Muchos a Muchos con Cuentas a través del pivote detalle_rutas
     */
    public function cuentas()
    {
        return $this->belongsToMany(
            CuentaDeuda::class,
            'detalle_rutas',
            'ID_Ruta',
            'ID_Cuenta'
        )->withPivot('ID_Detalle', 'ID_Usuario_Asigno', 'Orden_Visita', 'Estado_Visita', 'ID_Quita', 'Comentarios')
         ->withTimestamps();
    }

    /**
     * Relación 1 a N Distribuida: Obtener todas las visitas en campo realizadas en esta ruta
     */
    public function visitas()
    {
        return $this->hasManyThrough(
            VisitaCampo::class,
            DetalleRuta::class,
            'ID_Ruta',    // Foreign key en tabla detalle_rutas
            'ID_Detalle', // Foreign key en tabla visitas_campo
            'ID_Ruta',    // Local key en tabla rutas_diarias
            'ID_Detalle'  // Local key en tabla detalle_rutas
        );
    }
}