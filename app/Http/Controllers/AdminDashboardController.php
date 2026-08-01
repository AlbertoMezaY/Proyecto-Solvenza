<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CuentaDeuda; // Asegúrate de que el nombre del modelo coincida con el tuyo

class AdminDashboardController extends Controller
{
    public function index()
    {
        // 1. Contar el total de cuentas registradas en la tabla
        $totalCuentas = CuentaDeuda::count();

        // 2. Sumar el saldo de todas las cuentas
        $montoTotalMora = CuentaDeuda::sum('Saldo_Actual');

        // Retornamos la vista pasando las variables (asegúrate de que el nombre de la vista sea exacto)
        return view('admin.dashboard_admin_gen', compact('totalCuentas', 'montoTotalMora'));
    }
}