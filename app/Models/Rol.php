<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Rol extends Model
{
    // Indicarle a Laravel el nombre real de la tabla
    protected $table = 'roles';

    // Indicarle la llave primaria personalizada
    protected $primaryKey = 'ID_Rol';

    // Campos que se pueden llenar de forma masiva
    protected $fillable = ['Nombre_Rol', 'Permisos'];

    // Relación: Un Rol tiene muchos Usuarios
    public function usuarios(): HasMany
    {
        return $this->hasMany(Usuario::class, 'ID_Rol', 'ID_Rol');
    }
}