<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Direccion extends Model
{
    protected $table = 'direcciones';
    protected $primaryKey = 'ID_Direccion';
    protected $fillable = ['ID_Deudor', 'Calle_Numero', 'Colonia', 'CP', 'Latitud', 'Longitud'];

    // Relación inversamente proporcional: Una Dirección pertenece a un Deudor
    public function deudor(): BelongsTo
    {
        return $this->belongsTo(Deudor::class, 'ID_Deudor', 'ID_Deudor');
    }
}
