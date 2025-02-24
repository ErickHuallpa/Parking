<?php

namespace App\Livewire;

use Livewire\Component;
use App\Core\ListaPersonal;
use App\Core\Personal;
use App\Models\EstacionamientoModel;

use Jantinnerezo\LivewireAlert\LivewireAlert;

class Personalcrud extends Component
{
    use LivewireAlert;
    public $nombre,$apellidos,$email, $contrasena, $id_est, $personal_id;
    public $showModal = false;
    public $personales = [];
    public $editMode = false;
    public $search = '';
    public function render()
    { 
        $estacionamientos = EstacionamientoModel::all();
        return view('livewire.personalcrud', [
            'personales' => $this->personales,
        ],compact('estacionamientos'));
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
        $this->getPersonales();
    }

    public function getPersonales()
    {
        $listaPersonal = new ListaPersonal();
        if($this->search) {
            $this->personales = $listaPersonal->search($this->search);
        } else {
            $this->personales = $listaPersonal->list();
        }
    }

    
    public function resetInputFields()
    {
        $this->nombre = '';
        $this->apellidos = '';
        $this->email = '';
        $this->contrasena = '';
        $this->id_est = '';
        $this->personal_id = null;
    }

    public function store()
    {
        $this->validate([
            'nombre' => 'required',
            'apellidos' => 'required',
            'email' => 'required|email',
            'contrasena' => 'required|min:3',
            'id_est' => 'required'
        ]);

        $personal = new Personal($this->nombre, $this->apellidos, $this->email, $this->contrasena, $this->id_est);
        $listaPersonal = new ListaPersonal();
        $listaPersonal->add($personal);

        $this->getPersonales();
        $this->alert('success', 'Datos Guardados!');
        $this->closeModal();
    }

    public function edit($id)
    {
        $listaPersonal = new ListaPersonal();
        $personalData = collect($listaPersonal->list())->firstWhere('id_per', $id);
        if ($personalData) {
            $this->personal_id = $personalData->id_per;
            $this->nombre = $personalData->nombre;
            $this->apellidos = $personalData->apellidos;
            $this->email = $personalData->email;
            $this->contrasena = $personalData->contrasena;
            $this->id_est = $personalData->id_est;
            $this->editMode = true;
            $this->showModal = true;
        }
    }

    public function update()
    {
        $this->validate([
            'nombre' => 'required',
            'apellidos' => 'required',
            'email' => 'required|email',
            'contrasena' => 'required|min:3',
            'id_est' => 'required'
        ]);

        $personal = new Personal($this->nombre, $this->apellidos, $this->email, $this->contrasena, $this->id_est);
        $listaPersonal = new ListaPersonal();
        $listaPersonal->edit($personal, $this->personal_id);

        $this->getPersonales();
        $this->alert('success', 'Datos Guardados!');
        $this->closeModal();
    }

    public function delete($id)
    {   
        try {
            $listaPersonal = new ListaPersonal();
            $listaPersonal->delete($id);
            $this->getPersonales();
            $this->alert('success', 'Personal eliminado!');
        } catch (\Exception $e) {
            $this->alert('error', 'Error al eliminar el personal');
        }
    }
}
