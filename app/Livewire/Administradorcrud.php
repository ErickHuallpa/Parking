<?php

namespace App\Livewire;

use Livewire\Component;
use App\Core\ListaAdministrador;
use App\Core\Administrador;

use Jantinnerezo\LivewireAlert\LivewireAlert;

class Administradorcrud extends Component
{
    use LivewireAlert;
    public $nombre,$apellidos,$email, $contrasena, $administrador_id;
    public $showModal = false;
    public $administradores = [];
    public $editMode = false;
    public $search = '';
    public function render()
    {
        return view('livewire.administradorcrud', [
            'administradores' => $this->administradores,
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
        $this->getAdministradores();
    }

    public function getAdministradores()
    {
        $listaAdministrador = new ListaAdministrador();
        if($this->search) {
            $this->administradores = $listaAdministrador->search($this->search);
        } else {
            $this->administradores = $listaAdministrador->list();
        }
    }

    public function resetInputFields()
    {
        $this->nombre = '';
        $this->apellidos = '';
        $this->email = '';
        $this->contrasena = '';
        $this->administrador_id = null;
    }

    public function store()
    {
        $this->validate([
            'nombre' => 'required',
            'apellidos' => 'required',
            'email' => 'required|email',
            'contrasena' => 'required|min:3',
        ]);

        $administrador = new Administrador($this->nombre, $this->apellidos,$this->email, $this->contrasena);
        $listaAdministrador = new ListaAdministrador();
        $listaAdministrador->add($administrador);

        $this->getAdministradores();
        $this->alert('success', 'Datos Guardados!');
        $this->closeModal();
    }

    public function edit($id)
    {
        $listaAdministrador = new ListaAdministrador();
        $administradorData = collect($listaAdministrador->list())->firstWhere('id_admin', $id);
        if ($administradorData) {
            $this->administrador_id = $administradorData->id_admin;
            $this->nombre = $administradorData->nombre;
            $this->apellidos = $administradorData->apellidos;
            $this->email = $administradorData->email;
            $this->contrasena = $administradorData->contrasena;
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
        ]);

        $administrador = new Administrador($this->nombre, $this->apellidos,$this->email, $this->contrasena);
        $listaAdministrador = new ListaAdministrador();
        $listaAdministrador->edit($administrador, $this->administrador_id);

        $this->getAdministradores();
        $this->alert('success', 'Datos Guardados!');
        $this->closeModal();
    }

    public function delete($id)
    {   
        try {
            $listaAdministrador = new ListaAdministrador();
            $listaAdministrador->delete($id);
            $this->getAdministradores();
            $this->alert('success', 'Administrador eliminado!');
        } catch (\Exception $e) {
            $this->alert('error', 'Error al eliminar el administrador');
        }
    }
}
