<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VisitaCampo extends Model
{
    protected $table = 'visitas_campo';
    protected $primaryKey = 'ID_Visita';

    protected $fillable = [
        'ID_Detalle',
        'ID_Direccion',
        'ID_Resultado',
        'URL_Firma_Digital',
        'Observaciones',
        'Latitud_Captura',
        'Longitud_Captura'
    ];

    /**
     * Relación 1 a N: Una visita puede tener múltiples fotos de evidencia
     */
    public function evidencias()
    {
        return $this->hasMany(EvidenciaVisita::class, 'ID_Visita', 'ID_Visita');
    }

    /**
     * Relación pertenencia a DetalleRuta (Intermediario hacia la Ruta y la Cuenta)
     */
    public function detalleRuta()
    {
        return $this->belongsTo(DetalleRuta::class, 'ID_Detalle', 'ID_Detalle');
    }

    /**
     * Relación hacia Dirección visitada
     */
    public function direccion()
    {
        return $this->belongsTo(Direccion::class, 'ID_Direccion', 'ID_Direccion');
    }

    /**
     * Relación hacia Catálogo de Estatus (Resultado de la visita)
     */
    public function resultado()
    {
        return $this->belongsTo(CatalogoEstatus::class, 'ID_Resultado', 'ID_Estatus');
    }
}
