<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Core\ListaPersonal;

class PersonalController extends Controller
{
    private ListaPersonal $pers;
    public function __construct() {
        $this->pers = new ListaPersonal();
    }
    public function index(){
        $pers = $this->pers->list();
        return view('personales.index');
    }
}
