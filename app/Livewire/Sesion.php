<?php

namespace App\Livewire;

use Livewire\Component;
use App\Core\ListaConductor;
use App\Core\Conductor;
use Illuminate\Support\Facades\Session;
use Jantinnerezo\LivewireAlert\LivewireAlert;

class Sesion extends Component
{
    use LivewireAlert;
    
    public $email, $contrasena, $conductor_id;
    public $showModal = false;

    public function mount()
    {
        // Recuperar datos de la sesión si existen
        $loginData = session()->get('login_data', []);
        $this->email = $loginData['email'] ?? '';
        $this->contrasena = $loginData['contrasena'] ?? '';
    }

    public function render()
    {
        return view('livewire.sesion');
    }

    public function openModal()
    {
        $this->reset(['email', 'contrasena']);
        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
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

        // Guardar en la sesión para recuperarlo en la vista
        session()->put('login_data', [
            'email' => $this->email,
            'contrasena' => $this->contrasena
        ]);

        $this->alert('success', 'Datos Guardados!');
        $this->closeModal();
    }
}
