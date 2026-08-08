<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CuentaDeuda extends Model 
{
    protected $table = 'cuentas_deuda';
    protected $primaryKey = 'ID_Cuenta';
    
    protected $fillable = [
        'ID_Deudor', 
        'Banco_Origen', 
        'Monto_Original', 
        'Saldo_Actual', 
        'Saldo_Vencido',
        'Intereses_Simples',
        'Intereses_Moratorios',
        'Dias_Mora',
        'Tasa_Interes_Ordinaria',
        'Tasa_Interes_Moratoria',
        'Frecuencia_Tasa',
        'Fecha_Ultimo_Calculo',
        'Numero_Tarjeta',
        'Tipo_Tarjeta',
        'ID_Estatus', 
        'ID_Bucket',
        'Estatus_Descripcion',
        'ID_Usuario_Asignado'
    ];

    public function deudor() 
    { 
        return $this->belongsTo(Deudor::class, 'ID_Deudor', 'ID_Deudor'); 
    }
    
    public function pagos() 
    { 
        return $this->hasMany(Pago::class, 'ID_Cuenta', 'ID_Cuenta'); 
    }
    
    public function gestiones() 
    { 
        return $this->hasMany(HistorialGestion::class, 'ID_Cuenta', 'ID_Cuenta'); 
    }
    
    public function estatus() 
    {
        return $this->belongsTo(CatalogoEstatus::class, 'ID_Estatus', 'ID_Estatus');
    }

    public function usuarioAsignado() 
    {
        return $this->belongsTo(Usuario::class, 'ID_Usuario_Asignado', 'ID_Usuario');
    }
}