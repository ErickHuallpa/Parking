<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Core\ListaVehiculo;

class VehiculoController extends Controller
{
    private ListaVehiculo $vehiculo;
    public function __construct() {
        $this->vehiculo = new ListaVehiculo();
    }
    public function index(){
        $vehiculos = $this->vehiculo->list();
        return view('vehiculos.index');
    }
}
