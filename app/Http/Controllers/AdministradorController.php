<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Core\ListaAdministrador;

class AdministradorController extends Controller
{
    private ListaAdministrador $admins;
    public function __construct() {
        $this->admins = new ListaAdministrador();
    }
    public function index(){
        $admins = $this->admins->list();
        return view('administradores.index');
    }
}
