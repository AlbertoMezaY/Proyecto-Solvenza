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
        'Estado_Ruta'
    ];

    // Relación con visitas registradas
    public function visitas() 
    { 
        return $this->hasMany(VisitaCampo::class, 'ID_Ruta', 'ID_Ruta'); 
    }

    // NUEVA: Relación N a N con Cuentas a través de la pivote
    public function cuentas()
    {
        return $this->belongsToMany(
            CuentaDeuda::class,
            'detalle_rutas',  // Nombre de la tabla pivote
            'ID_Ruta',        // FK de este modelo en la pivote
            'ID_Cuenta'       // FK del modelo destino en la pivote
        )->withPivot('Orden_Visita', 'Estado_Visita')
         ->withTimestamps();
    }
}