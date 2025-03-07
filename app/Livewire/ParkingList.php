<?php

namespace App\Livewire;

use Livewire\Component;
use App\Core\ListaParking;
use App\Core\Parking;

class ParkingList extends Component
{
    public $parkings = [];
    public function render()
    {
        $this->getParkings();
        return view('livewire.parking-list', [
            'parkings' => $this->parkings,
        ]);
    }
    public function getParkings()
    {
        $listaParking = new ListaParking();
        $this->parkings = $listaParking->list();
    }
}
