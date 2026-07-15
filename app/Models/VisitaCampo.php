<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VisitaCampo extends Model {
    protected $table = 'visitas_campo';
    protected $primaryKey = 'ID_Visita';
    protected $fillable = ['ID_Ruta', 'ID_Cuenta', 'ID_Direccion', 'Resultado', 'URL_Foto_Evidencia', 'Latitud_Captura', 'Longitud_Captura'];
}
