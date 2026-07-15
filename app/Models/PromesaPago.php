<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PromesaPago extends Model {
    protected $table = 'promesas_pago';
    protected $primaryKey = 'ID_Promesa';
    protected $fillable = ['ID_Cuenta', 'Monto_Acordado', 'Fecha_Limite', 'Cumplida'];
}
