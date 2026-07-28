<?php

namespace App\Models;
use App\Models\CatalogoEstatus;
use Illuminate\Database\Eloquent\Model;

class CuentaDeuda extends Model {
    protected $table = 'cuentas_deuda';
    protected $primaryKey = 'ID_Cuenta';
    protected $fillable = ['ID_Deudor', 'Banco_Origen', 'Monto_Original', 'Saldo_Actual', 'ID_Estatus', 'ID_Usuario_Asignado'];

    public function deudor() { return $this->belongsTo(Deudor::class, 'ID_Deudor', 'ID_Deudor'); }
    public function pagos() { return $this->hasMany(Pago::class, 'ID_Cuenta', 'ID_Cuenta'); }
    public function gestiones() { return $this->hasMany(HistorialGestion::class, 'ID_Cuenta', 'ID_Cuenta'); }
    public function estatus()
{
    return $this->belongsTo(CatalogoEstatus::class, 'ID_Estatus', 'ID_Estatus');
}
}
