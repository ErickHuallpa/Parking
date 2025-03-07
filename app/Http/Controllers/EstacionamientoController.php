<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Core\ListaEstacionamiento;

class EstacionamientoController extends Controller
{
    private ListaEstacionamiento $estacionamiento;
    public function __construct() {
        $this->estacionamiento = new ListaEstacionamiento();
    }
    public function index(){
        $estacionamientos = $this->estacionamiento->list();
        return view('estacionamientos.index');
    }
}
