<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Core\ListaConductor;

class ConductorController extends Controller
{
    private ListaConductor $conduc;
    public function __construct() {
        $this->conduc = new ListaConductor();
    }
    public function index(){
        $conduc = $this->conduc->list();
        return view('conductores.index');
    }
}
