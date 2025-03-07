<?php
namespace App\Livewire;

use Livewire\Component;
use App\Core\ListaEstacionamiento;
use App\Core\Estacionamiento;
use Jantinnerezo\LivewireAlert\LivewireAlert;

class EstacionamientoAdd extends Component
{
    use LivewireAlert;
    public $nombre, $direccion, $hora_apertura, $hora_cierre, $capacidad_automoviles, $ocupado_automoviles=0, $capacidad_colectivos, $ocupado_colectivos=0, $tarifa_automovil, $tarifa_colectivo, $estado='activo', $estacionamiento_id;
    public $latitud = '';
    public $longitud = '';
    public $estacionamientos = [];
    public $editMode = false;
    public $search = '';



    public function render()
    {
        return view('livewire.estacionamiento-add', [
            'estacionamientos' => $this->estacionamientos,
        ]);
    }
    

    public function setCoordinates($lat, $lng)
    {
        $this->latitud = (string) $lat;
        $this->longitud = (string) $lng;
    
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
        return redirect()->to('/estacionamientos');
    }
    
}