<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pago extends Model {
    protected $table = 'pagos';
    protected $primaryKey = 'ID_Pago';
    protected $fillable = ['ID_Cuenta', 'ID_Promesa', 'Monto_Pagado', 'Fecha_Pago'];
}
