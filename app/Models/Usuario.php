<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Usuario extends Authenticatable
{
    use Notifiable;

    protected $table = 'usuarios';
    protected $primaryKey = 'ID_Usuario';

    protected $fillable = [
        'Nombre',
        'Correo',
        'Password',
        'ID_Rol',
        'Activo',
    ];

    // Ocultar campos sensibles en consultas estructuradas (como APIs)
    protected $hidden = [
        'Password',
        'remember_token',
    ];

    // Mapear el password nativo de Laravel con tu columna 'Password'
    public function getAuthPassword()
    {
        return $this->Password;
    }

    // Relación: Un Usuario pertenece a un Rol
    public function rol(): BelongsTo
    {
        return $this->belongsTo(Rol::class, 'ID_Rol', 'ID_Rol');
    }
}