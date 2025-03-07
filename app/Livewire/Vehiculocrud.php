<?php

namespace App\Livewire;

use Livewire\Component;
use App\Core\ListaVehiculo;
use App\Core\Vehiculo;
use App\Models\ConductorModel;
use Jantinnerezo\LivewireAlert\LivewireAlert;

class Vehiculocrud extends Component
{
    use LivewireAlert;
    public $placa, $tipo_vehiculo, $id_con = null, $vehiculo_id;
    public $showModal = false;
    public $vehiculos = [];
    public $editMode = false;
    public $search = '';
    public function render()
    {
        $this->getVehiculos();
        $conductores = ConductorModel::all();
        return view('livewire.vehiculocrud', [
            'vehiculos' => $this->vehiculos,
        ],compact('conductores'));
    }

    public function openModal()
    {
        $this->resetInputFields();
        $this->editMode = false;
        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
    }

    
    public function getVehiculos()
    {
        $listaVehiculo = new ListaVehiculo();
        if($this->search) {
            $this->vehiculos = $listaVehiculo->search($this->search);
        } else {
            $this->vehiculos = $listaVehiculo->list();
        }
    }
    
    public function resetInputFields()
    {
        $this->placa = '';
        $this->tipo_vehiculo = '';
        $this->id_con = NULL;
        $this->vehiculo_id = null;
    }

    public function store()
    {
        $this->validate([
            'placa' => 'required',
            'tipo_vehiculo' => 'required',
            'id_con' => 'nullable'
        ]);

        $vehiculo = new Vehiculo($this->placa, $this->tipo_vehiculo, $this->id_con);
        $listaVehiculo = new ListaVehiculo();
        $listaVehiculo->add($vehiculo);

        $this->getVehiculos();
        $this->alert('success', 'Datos Guardados!');
        $this->closeModal();
    }

    public function edit($id)
    {
        $listaVehiculo = new ListaVehiculo();
        $vehiculoData = collect($listaVehiculo->list())->firstWhere('id_vehi', $id);
        if ($vehiculoData) {
            $this->vehiculo_id = $vehiculoData->id_vehi;
            $this->placa = $vehiculoData->placa;
            $this->tipo_vehiculo = $vehiculoData->tipo_vehiculo;
            $this->id_con = $vehiculoData->id_con;
            $this->editMode = true;
            $this->showModal = true;
        }
    }

    public function update()
    {
        $this->validate([
            'placa' => 'required',
            'tipo_vehiculo' => 'required',
            'id_con' => 'nullable'
        ]);

        $vehiculo = new Vehiculo($this->placa, $this->tipo_vehiculo, $this->id_con);
        $listaVehiculo = new ListaVehiculo();
        $listaVehiculo->edit($vehiculo, $this->vehiculo_id);

        $this->getVehiculos();
        $this->alert('success', 'Datos Guardados!');
        $this->closeModal();
    }
}
