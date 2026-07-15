<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Deudor extends Model
{
    protected $table = 'deudores';
    protected $primaryKey = 'ID_Deudor';
    protected $fillable = ['Nombre_Completo', 'RFC_CURP', 'Telefono_Principal', 'Correo'];

    // Relación: Un Deudor puede tener muchas Direcciones registradas
    public function direcciones(): HasMany
    {
        return $this->hasMany(Direccion::class, 'ID_Deudor', 'ID_Deudor');
    }
}
