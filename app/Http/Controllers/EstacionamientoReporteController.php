<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\ParkingModel;

class EstacionamientoReporteController extends Controller
{
    public function generarPDF($id)
    {
        $parkings = ParkingModel::where('id_est', $id)->get();

        $estacionamientoNombre = $parkings->first()?->estacionamiento->nombre ?? 'Estacionamiento Desconocido';

        $pdf = Pdf::loadView('reportes.estacionamientos-pdf', [
            'parkings' => $parkings,
            'estacionamientoNombre' => $estacionamientoNombre
        ]);

        return $pdf->download('reporte-estacionamiento-' . $id . '.pdf');
    }
}
