<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RutaDiaria extends Model {
    protected $table = 'rutas_diarias';
    protected $primaryKey = 'ID_Ruta';
    protected $fillable = ['ID_Usuario_Campo', 'Fecha_Asignacion', 'Estado_Ruta'];

    public function visitas() { return $this->hasMany(VisitaCampo::class, 'ID_Ruta', 'ID_Ruta'); }
}
