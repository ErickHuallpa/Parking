<?php

namespace App\Livewire;

use Livewire\Component;
use App\Core\ListaConductor;
use App\Core\Conductor;

use Jantinnerezo\LivewireAlert\LivewireAlert;


class Conductorcrud extends Component
{
    use LivewireAlert;
    public $email, $contrasena, $conductor_id;
    public $showModal = false;
    public $conductores = [];
    public $editMode = false;
    public $search = '';


    public function mount()
    {
        $this->getConductores();
    }

    public function getConductores()
    {
        $listaConductor = new ListaConductor();
        if($this->search) {
            $this->conductores = $listaConductor->search($this->search);
        } else {
            $this->conductores = $listaConductor->list();
        }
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

    public function resetInputFields()
    {
        $this->email = '';
        $this->contrasena = '';
        $this->conductor_id = null;
    }

    public function store()
    {
        $this->validate([
            'email' => 'required|email',
            'contrasena' => 'required|min:3',
        ]);

        $conductor = new Conductor($this->email, $this->contrasena);
        $listaConductor = new ListaConductor();
        $listaConductor->add($conductor);

        $this->getConductores();
        $this->alert('success', 'Datos Guardados!');
        $this->closeModal();
    }

    public function edit($id)
    {
        $listaConductor = new ListaConductor();
        $conductorData = collect($listaConductor->list())->firstWhere('id_con', $id);
        if ($conductorData) {
            $this->conductor_id = $conductorData->id_con;
            $this->email = $conductorData->email;
            $this->contrasena = $conductorData->contrasena;
            $this->editMode = true;
            $this->showModal = true;
        }
    }

    public function update()
    {
        $this->validate([
            'email' => 'required|email',
            'contrasena' => 'required|min:3',
        ]);

        $conductor = new Conductor($this->email, $this->contrasena);
        $listaConductor = new ListaConductor();
        $listaConductor->edit($conductor, $this->conductor_id);

        $this->getConductores();
        $this->alert('success', 'Datos Guardados!');
        $this->closeModal();
    }

    public function delete($id)
    {   
        try {
            $listaConductor = new ListaConductor();
            $listaConductor->delete($id);
            $this->getConductores();
            $this->alert('success', 'Conductor eliminado!');
        } catch (\Exception $e) {
            $this->alert('error', 'Error al eliminar el conductor');
        }
    }


    public function render()
    {
        return view('livewire.conductorcrud', [
            'conductores' => $this->conductores,
        ]);
    }
}
