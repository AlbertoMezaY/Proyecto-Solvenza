<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HistorialGestion extends Model {
    protected $table = 'historial_gestiones';
    protected $primaryKey = 'ID_Gestion';
    protected $fillable = ['ID_Cuenta', 'ID_Usuario', 'Fecha_Hora', 'Tipo_Contacto', 'Notas'];
}
