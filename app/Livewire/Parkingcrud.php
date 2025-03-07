<?php

namespace App\Livewire;

use Livewire\Component;
use App\Core\ListaVehiculo;
use App\Models\VehiculoModel;
use App\Models\EstacionamientoModel;
use App\Core\ListaParking;
use App\Core\Parking;
use App\Core\ListaEstacionamiento;
use App\Core\Estacionamiento;
use App\Models\ParkingModel;
use Illuminate\Support\Facades\Auth;
use App\Models\TipoPagoModel;
use Carbon\Carbon;

use Jantinnerezo\LivewireAlert\LivewireAlert;

class Parkingcrud extends Component
{
    use LivewireAlert;
    public $ingreso, $salida, $reserva, $id_est, $id_vehi, $total_pagar, $id_pago;
    public $tipoPago = "Efectivo";
    public $tiposPago;
    public $parkings = [];
    public $vehiculos = [];
    public $searchVehi = '';
    public $placa, $tipo_vehiculo, $id_con = null, $vehiculo_id;
    public $showModal = false;
    public function render()
    {
        $this->getParkings();
        $this->tiposPago = TipoPagoModel::all(); 
        $this->id_pago = TipoPagoModel::where('nombre', 'efectivo')->value('id_pago');
        return view('livewire.parkingcrud', [
            'vehiculos' => $this->vehiculos,
            'parkings' => $this->parkings,
        ]);
    }
    public function openModal()
    {
        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->resetVehiculoData();
    }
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
            return redirect()->route('vehiculos.index');
        }
    }
    public function getParkings()
    {
        $listaParking = new ListaParking();
        $this->parkings = $listaParking->list();

    }
    public function resetVehiculoData()
    {
        $this->placa = '';
        $this->tipo_vehiculo = '';
        $this->id_vehi = null;
        $this->searchVehi = '';
    }
        
    public function guardar()
    {
        $this->validate([
            'id_vehi' => 'required',
        ]);

        $user = Auth::user();
        $this->id_est = $user->id_est;

        $estacionamiento = EstacionamientoModel::find($this->id_est);
        if ($this->tipo_vehiculo == 'automovil' && $estacionamiento->ocupado_automoviles >= $estacionamiento->capacidad_automoviles) {
            $this->alert('warning', 'No hay espacio disponible para automóviles');
            return;
        } elseif ($this->tipo_vehiculo == 'colectivo' && $estacionamiento->ocupado_colectivos >= $estacionamiento->capacidad_colectivos) {
            $this->alert('warning', 'No hay espacio disponible para colectivos');
            return;
        }

        $this->ingreso = now()->timezone('America/La_Paz');
        $this->salida = null;
        $this->total_pagar = null;

        $parking = new Parking($this->ingreso, $this->salida, $this->reserva, $this->id_est, $this->id_vehi, $this->total_pagar, $this->id_pago);
        $listaParking = new ListaParking();
        $listaParking->add($parking);

        if ($this->tipo_vehiculo == 'automovil') {
            $estacionamiento->increment('ocupado_automoviles');
        } elseif ($this->tipo_vehiculo == 'colectivo') {
            $estacionamiento->increment('ocupado_colectivos');
        }

        $this->getParkings();
        $this->alert('success', 'Parking guardado exitosamente');
        $this->resetVehiculoData();
    }

    public function delete($id)
    {
        $parking = ParkingModel::find($id);
        $this->placa = $parking->vehiculo->placa;
        $this->tipo_vehiculo = $parking->vehiculo->tipo_vehiculo;
        $this->ingreso = $parking->ingreso;
        $this->salida = now()->timezone('America/La_Paz');
        $diferencia = (strtotime($this->salida) - strtotime($this->ingreso)) / 60;
        
        $vehiculo = VehiculoModel::find($parking->id_vehi);
        $tipo_vehiculo = $vehiculo->tipo_vehiculo;
        $user = Auth::user();
        $this->id_est = $user->id_est;
        $estacionamiento = EstacionamientoModel::find($this->id_est);
    
        if (!$estacionamiento) {
            $this->alert('error', 'No se encontró el estacionamiento');
            return;
        }
    
        if ($tipo_vehiculo == 'automovil') {
            $tarifa = $estacionamiento->tarifa_automovil;
        } elseif ($tipo_vehiculo == 'colectivo') {
            $tarifa = $estacionamiento->tarifa_colectivo;
        } else {
            $this->alert('error', 'Tipo de vehículo no válido');
            return;
        }
    
        if ($diferencia <= 30) {
            $this->total_pagar = $tarifa; 
        } else {
            $horas_cobradas = max(1, ceil($diferencia / 60));
            $this->total_pagar = $horas_cobradas * $tarifa;
        }
    
        
    
        $parking->salida = $this->salida;
        $parking->total_pagar = $this->total_pagar;
        $parking->save();
    
        if ($this->tipo_vehiculo == 'automovil') {
            $estacionamiento->decrement('ocupado_automoviles');
        } elseif ($this->tipo_vehiculo == 'colectivo') {
            $estacionamiento->decrement('ocupado_colectivos');
        }
    
        $this->getParkings();
        
        $this->alert('success', 'Salida registrada exitosamente');
        $this->openModal();
    }

    public function finalizarReserva($id)
    {
        $parking = ParkingModel::find($id);
        if (!$parking) {
            $this->alert('error', 'Parking no encontrado');
            return;
        }

        $parking->ingreso = now()->timezone('America/La_Paz');
        $parking->save();

        $this->getParkings();
        $this->alert('success', 'Ingreso actualizado exitosamente');
    }
    public function cancelarReserva($id)
    {
        $parking = ParkingModel::find($id);
        $this->tipo_vehiculo = $parking->vehiculo->tipo_vehiculo;
        if (!$parking) {
            $this->alert('error', 'Parking no encontrado');
            return;
        }
        $parking->ingreso = now()->timezone('America/La_Paz');
        $parking->salida = now()->timezone('America/La_Paz');
        $parking->save();

        $user = Auth::user();
        $this->id_est = $user->id_est;
        $estacionamiento = EstacionamientoModel::find($this->id_est);
        if ($this->tipo_vehiculo == 'automovil') {
            $estacionamiento->decrement('ocupado_automoviles');
        } elseif ($this->tipo_vehiculo == 'colectivo') {
            $estacionamiento->decrement('ocupado_colectivos');
        }

        $this->resetVehiculoData();
        $this->getParkings();
        $this->alert('success', 'Reserva cancelada exitosamente');
    }
    
}