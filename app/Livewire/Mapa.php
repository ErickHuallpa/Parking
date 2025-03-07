<?php

namespace App\Livewire;

use Livewire\Component;
use App\Core\ListaEstacionamiento;
use App\Core\Estacionamiento;
use App\Models\EstacionamientoModel;
use App\Models\VehiculoModel;
use App\Core\ListaParking;
use App\Core\ListaVehiculo;
use App\Core\Vehiculo;
use App\Core\Parking;
use App\Models\ParkingModel;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Illuminate\Support\Facades\Auth;

class Mapa extends Component
{
    use LivewireAlert;
    public $ingreso, $salida, $reserva, $id_est, $id_vehi, $total_pagar, $id_pago=2;
    public $estacionamientos = [];
    public $search = '';
    public $showModal = false;
    public $selectedLocationId = null;

    public $vehiculos = [];
    public $searchVehi = '';
    public $placa, $tipo_vehiculo, $id_con , $vehiculo_id;
    
    public $placas;
    public $showModalVehiculo = false;
    
    public function render()
    {
        //
        return view('livewire.mapa', [
            'estacionamientos' => $this->estacionamientos,
            'vehiculos' => $this->vehiculos,
        ]);
    }
    protected $listeners = ['openModal'];
    
    public function buscarVehiculo()
    {
        $vehiculo = VehiculoModel::where('placa', $this->searchVehi)->first();

        if ($vehiculo) {
            $this->placa = $vehiculo->placa;
            $this->id_vehi = $vehiculo->id_vehi;
            $this->tipo_vehiculo = $vehiculo->tipo_vehiculo;
        } else {
            $this->placa = '';
            $this->tipo_vehiculo = '';
            $this->alert('warning', 'Vehículo no encontrado');
            $this->closeModal();
            $this->openModalVehiculo();
        }
    }
    public function resetVehiculoData()
    {
        $this->placa = '';
        $this->tipo_vehiculo = '';
        $this->id_vehi = null;
        $this->searchVehi = '';
    }

    public function openModal()
    {
        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
    }

    public function openModalVehiculo()
    {
        $this->showModalVehiculo = true;
        $this->closeModal();
    }

    public function closeModalVehiculo()
    {
        $this->showModalVehiculo = false;
    }

    public function mount()
    {
        $this->getEstacionamientos();
        if(Auth::guard('conductores')->check()){
            $this->placas = VehiculoModel::where('id_con', Auth::guard('conductores')->user()->id_con)->get();
        }
    }
    public function storeV()
    {
        $this->validate([
            'placa' => 'required',
            'tipo_vehiculo' => 'required'
        ]);
        $this->id_con = Auth::guard('conductores')->user()->id_con;

        $vehiculo = new Vehiculo($this->placa, $this->tipo_vehiculo, $this->id_con);
        $listaVehiculo = new ListaVehiculo();
        $listaVehiculo->add($vehiculo);

        $this->alert('success', 'Datos Guardados!');
        $this->closeModalVehiculo();
        $this->resetVehiculoData();
        $this->mount();
        $this->openModal();
    }

    public function getEstacionamientos()
    {
        $listaEstacionamiento = new ListaEstacionamiento();
        $this->estacionamientos = $this->search ? $listaEstacionamiento->search($this->search) : $listaEstacionamiento->list();
    }

    public function guardar()
    {
        $this->validate([
            'id_vehi' => 'required',
        ]);

        $vehiculo = VehiculoModel::find($this->id_vehi);
        if (!$vehiculo) {
            $this->alert('error', 'Vehículo no encontrado');
            return;
        }

        $this->tipo_vehiculo = $vehiculo->tipo_vehiculo;
        $this->id_est = $this->selectedLocationId;

        $estacionamiento = EstacionamientoModel::find($this->id_est);
        if (!$estacionamiento) {
            $this->alert('error', 'Estacionamiento no encontrado');
            return;
        }

        if ($this->tipo_vehiculo == 'automovil' && $estacionamiento->ocupado_automoviles >= $estacionamiento->capacidad_automoviles) {
            $this->alert('warning', 'No hay espacio disponible para automóviles');
            return;
        } elseif ($this->tipo_vehiculo == 'colectivo' && $estacionamiento->ocupado_colectivos >= $estacionamiento->capacidad_colectivos) {
            $this->alert('warning', 'No hay espacio disponible para colectivos');
            return;
        }

        $tarifa = match ($this->tipo_vehiculo) {
            'automovil' => $estacionamiento->tarifa_automovil,
            'colectivo' => $estacionamiento->tarifa_colectivo,
            default => null
        };

        if ($tarifa === null) {
            $this->alert('error', 'Tipo de vehículo no válido');
            return;
        }

        $this->ingreso = null;
        $this->salida = null;
        $this->reserva = now()->timezone('America/La_Paz');
        $this->total_pagar = $tarifa;

        $parking = new Parking($this->ingreso, $this->salida, $this->reserva, $this->id_est, $this->id_vehi, $this->total_pagar, $this->id_pago);
        $listaParking = new ListaParking();
        $listaParking->add($parking);

        if ($this->tipo_vehiculo == 'automovil') {
            $estacionamiento->increment('ocupado_automoviles');
        } elseif ($this->tipo_vehiculo == 'colectivo') {
            $estacionamiento->increment('ocupado_colectivos');
        }

        $this->alert('success', 'Parking guardado exitosamente');
        $this->closeModalVehiculo();
    }


    
}