<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CatalogoEstatusSeeder extends Seeder
{
    public function run()
    {
        $estatus = [
            ['ID_Estatus' => 1, 'Nombre_Estatus' => 'Sin Gestionar', 'ID_Etapa' => 1, 'Descripcion_Accion' => 'Cuenta nueva. Acción: Asigna a la cola telefónica.'],
            ['ID_Estatus' => 2, 'Nombre_Estatus' => 'No Contesta / Buzón', 'ID_Etapa' => 1, 'Descripcion_Accion' => 'Timbra pero no responden. Acción: Mantiene en cobr...'],
            ['ID_Estatus' => 3, 'Nombre_Estatus' => 'Cuelga la Llamada', 'ID_Etapa' => 1, 'Descripcion_Accion' => 'Contesta pero cuelga. Acción: Mantiene en cobranza...'],
            ['ID_Estatus' => 4, 'Nombre_Estatus' => 'Recado con Tercero', 'ID_Etapa' => 1, 'Descripcion_Accion' => 'Se dejó recado. Acción: Pausa 24 horas y regresa a...'],
            ['ID_Estatus' => 5, 'Nombre_Estatus' => 'Teléfonos Inválidos', 'ID_Etapa' => 1, 'Descripcion_Accion' => 'Los teléfonos rebotan. Acción: Sale del teléfono y...'],
            ['ID_Estatus' => 6, 'Nombre_Estatus' => 'Contacto Establecido', 'ID_Etapa' => 1, 'Descripcion_Accion' => 'Hay diálogo sin acuerdo. Acción: Mantiene en cobra...'],
            ['ID_Estatus' => 7, 'Nombre_Estatus' => 'Promesa de Pago', 'ID_Etapa' => 1, 'Descripcion_Accion' => 'Compromiso de pago agendado. Acción: Pausa la cobr...'],
            ['ID_Estatus' => 8, 'Nombre_Estatus' => 'Promesa Rota', 'ID_Etapa' => 1, 'Descripcion_Accion' => 'No se registró el pago. Acción: Regresa a cobranza...'],
            ['ID_Estatus' => 9, 'Nombre_Estatus' => 'Negativa de Pago', 'ID_Etapa' => 1, 'Descripcion_Accion' => 'Se niega a pagar por teléfono. Acción: Cambia inme...'],
            ['ID_Estatus' => 10, 'Nombre_Estatus' => 'En Ruta', 'ID_Etapa' => 2, 'Descripcion_Accion' => 'Teléfonos inactivos o agotados. Acción: Sale del c...'],
            ['ID_Estatus' => 11, 'Nombre_Estatus' => 'Carta Entregada', 'ID_Etapa' => 2, 'Descripcion_Accion' => 'El notificador entregó el requerimiento. Acción: R...'],
            ['ID_Estatus' => 12, 'Nombre_Estatus' => 'No Localizado', 'ID_Etapa' => 2, 'Descripcion_Accion' => 'El notificador confirma que se mudó. Acción: Regre...'],
            ['ID_Estatus' => 13, 'Nombre_Estatus' => 'Cobranza Dual', 'ID_Etapa' => 3, 'Descripcion_Accion' => 'Es un deudor difícil (rompe promesas o se niega a ...'],
            ['ID_Estatus' => 14, 'Nombre_Estatus' => 'Convenio en Marcha', 'ID_Etapa' => 4, 'Descripcion_Accion' => 'Plan de pagos formalizado. Acción: Pausa a telefon...'],
            ['ID_Estatus' => 15, 'Nombre_Estatus' => 'Revisión Legal', 'ID_Etapa' => 5, 'Descripcion_Accion' => 'La cobranza dual falló. Acción: Sale de cobranza o...'],
            ['ID_Estatus' => 16, 'Nombre_Estatus' => 'En Proceso Judicial', 'ID_Etapa' => 5, 'Descripcion_Accion' => 'Demanda presentada. Acción: Actualizaciones manual...'],
            ['ID_Estatus' => 17, 'Nombre_Estatus' => 'Cuenta Incobrable', 'ID_Etapa' => 6, 'Descripcion_Accion' => 'Sin viabilidad. Acción: Cierre definitivo.'],
            ['ID_Estatus' => 18, 'Nombre_Estatus' => 'Cuenta Pagada', 'ID_Etapa' => 6, 'Descripcion_Accion' => 'Saldo en cero. Acción: Generar carta de no adeudo.'],
        ];

        DB::table('catalogo_estatus')->insert($estatus);
    }
}
