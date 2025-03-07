<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Core\ListaParking;

class ParkingController extends Controller
{
    private ListaParking $parking;
    public function __construct() {
        $this->parking = new ListaParking();
    }
    public function index(){
        $parkings = $this->parking->list();
        return view('parkings.index');
    }
}
