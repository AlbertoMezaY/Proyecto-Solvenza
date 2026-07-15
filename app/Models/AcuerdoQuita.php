<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AcuerdoQuita extends Model {
    protected $table = 'acuerdos_quita';
    protected $primaryKey = 'ID_Quita';
    protected $fillable = ['ID_Cuenta', 'Monto_Descuento', 'Porcentaje', 'Archivo_Carta_Convenio'];
}
