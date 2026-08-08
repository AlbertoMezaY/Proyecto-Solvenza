<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HistorialGestion extends Model 
{
    protected $table = 'historial_gestiones';
    protected $primaryKey = 'ID_Gestion';

    protected $fillable = [
        'ID_Cuenta', 
        'ID_Usuario', 
        'Fecha_Hora', 
        'Tipo_Contacto', 
        'comentarios',          // Nombre exacto según migración
        'id_estatus_inicial', 
        'id_estatus_final'
    ];

    public function cuenta()
    {
        return $this->belongsTo(CuentaDeuda::class, 'ID_Cuenta', 'ID_Cuenta');
    }

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'ID_Usuario', 'ID_Usuario');
    }

    public function estatusInicial()
    {
        return $this->belongsTo(CatalogoEstatus::class, 'id_estatus_inicial', 'ID_Estatus');
    }

    public function estatusFinal()
    {
        return $this->belongsTo(CatalogoEstatus::class, 'id_estatus_final', 'ID_Estatus');
    }
}