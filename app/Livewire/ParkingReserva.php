<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\EstacionamientoModel;

class ParkingReserva extends Component
{
    // public $estacionamiento;

    // // Recibimos el parámetro id_est de la URL
    // public function mount($id_est)
    // {
    //     // Obtener el estacionamiento desde la base de datos
    //     $this->estacionamiento = EstacionamientoModel::find($id_est);
    // }
    public function render()
    {
        return view('livewire.parking-reserva');
    }
}
