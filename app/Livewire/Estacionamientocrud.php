<?php

namespace App\Livewire;

use Livewire\Component;
use App\Core\ListaEstacionamiento;
use App\Core\Estacionamiento;

use Jantinnerezo\LivewireAlert\LivewireAlert;

class Estacionamientocrud extends Component
{
    use LivewireAlert;
    public $nombre, $direccion, $hora_apertura, $hora_cierre, $latitud, $longitud, $capacidad_automoviles, $ocupado_automoviles=0, $capacidad_colectivos, $ocupado_colectivos=0, $tarifa_automovil, $tarifa_colectivo, $estado, $estacionamiento_id;
    public $showModal = false;
    public $estacionamientos = [];
    public $editMode = false;
    public $search = '';

    public function render()
    {
        return view('livewire.estacionamientocrud', [
            'estacionamientos' => $this->estacionamientos,
        ]);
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
    public function mount()
    {
        $this->getEstacionamientos();
    }

    public function getEstacionamientos()
    {
        $listaEstacionamiento = new ListaEstacionamiento();
        if($this->search) {
            $this->estacionamientos = $listaEstacionamiento->search($this->search);
        } else {
            $this->estacionamientos = $listaEstacionamiento->list();
        }
    }

    public function resetInputFields()
    {
        $this->nombre = '';
        $this->direccion = '';
        $this->hora_apertura = '';
        $this->hora_cierre = '';
        $this->latitud = '';
        $this->longitud = '';
        $this->capacidad_automoviles = '';
        $this->capacidad_colectivos = '';
        $this->tarifa_automovil = '';
        $this->tarifa_colectivo = '';
        $this->estado = '';
        $this->estacionamiento_id = null;
    }
    public function store()
    {
        $this->validate([
            'nombre' => 'required|string',
            'direccion' => 'required|string',
            'hora_apertura' => 'required',
            'hora_cierre' => 'required',
            'latitud' => 'required',
            'longitud' => 'required',
            'capacidad_automoviles' => 'required|integer',
            'ocupado_automoviles' => 'required|int|min:0',
            'capacidad_colectivos' => 'required|integer',
            'ocupado_colectivos' => 'required|int|min:0',
            'tarifa_automovil' => 'required|numeric',
            'tarifa_colectivo' => 'required|numeric',
            'estado' => 'required|string',
        ]);

        $estacionamiento = new Estacionamiento(
            $this->nombre,
            $this->direccion,
            $this->hora_apertura,
            $this->hora_cierre,
            $this->latitud,
            $this->longitud,
            $this->capacidad_automoviles,
            $this->ocupado_automoviles,
            $this->capacidad_colectivos,
            $this->ocupado_colectivos,
            $this->tarifa_automovil,
            $this->tarifa_colectivo,
            $this->estado
        );
        $listaEstacionamiento = new ListaEstacionamiento();
        $listaEstacionamiento->add($estacionamiento);

        $this->getEstacionamientos();
        $this->alert('success', 'Datos Guardados!');
        $this->closeModal();
    }

    public function edit($id)
    {
        $listaEstacionamiento = new ListaEstacionamiento();
        $estacionamientoData = collect($listaEstacionamiento->list())->firstWhere('id_est', $id);
        if ($estacionamientoData) {
            $this->estacionamiento_id = $estacionamientoData->id_est;
            $this->nombre = $estacionamientoData->nombre;
            $this->direccion = $estacionamientoData->direccion;
            $this->hora_apertura = $estacionamientoData->hora_apertura;
            $this->hora_cierre = $estacionamientoData->hora_cierre;
            $this->latitud = $estacionamientoData->latitud;
            $this->longitud = $estacionamientoData->longitud;
            $this->capacidad_automoviles = $estacionamientoData->capacidad_automoviles;
            $this->ocupado_automoviles = $estacionamientoData->ocupado_automoviles;
            $this->capacidad_colectivos = $estacionamientoData->capacidad_colectivos;
            $this->ocupado_colectivos = $estacionamientoData->ocupado_colectivos;
            $this->tarifa_automovil = $estacionamientoData->tarifa_automovil;
            $this->tarifa_colectivo = $estacionamientoData->tarifa_colectivo;
            $this->estado = $estacionamientoData->estado;
            $this->editMode = true;
            $this->showModal = true;
        }
    }

    public function update()
    {
        $this->validate([
            'nombre' => 'required|string',
            'direccion' => 'required|string',
            'hora_apertura' => 'required',
            'hora_cierre' => 'required',
            'latitud' => 'required',
            'longitud' => 'required',
            'capacidad_automoviles' => 'required|integer',
            'ocupado_automoviles' => 'required|int|min:0',
            'capacidad_colectivos' => 'required|integer',
            'ocupado_colectivos' => 'required|int|min:0',
            'tarifa_automovil' => 'required|numeric',
            'tarifa_colectivo' => 'required|numeric',
            'estado' => 'required|string',
        ]);

        $estacionamiento = new Estacionamiento(
            $this->nombre,
            $this->direccion,
            $this->hora_apertura,
            $this->hora_cierre,
            $this->latitud,
            $this->longitud,
            $this->capacidad_automoviles,
            $this->ocupado_automoviles,
            $this->capacidad_colectivos,
            $this->ocupado_colectivos,
            $this->tarifa_automovil,
            $this->tarifa_colectivo,
            $this->estado
        );
        $listaEstacionamiento = new ListaEstacionamiento();
        $listaEstacionamiento->edit($estacionamiento, $this->estacionamiento_id);

        $this->getEstacionamientos();
        $this->alert('success', 'Datos Actualizados!');
        $this->closeModal();
    }

    public function delete($id)
    {   
        try {
            $listaEstacionamiento = new ListaEstacionamiento();
            $listaEstacionamiento->delete($id);
            $this->getEstacionamientos();
            $this->alert('success', 'Estacionamiento eliminado!');
        } catch (\Exception $e) {
            $this->alert('error', 'Error al eliminar el estacionamiento');
        }
    }
}
