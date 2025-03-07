<?php 
namespace App\Core\Services;
use App\Core\Vehiculo;
use App\Models\VehiculoModel;
use App\Core\Services\VehiculoValidator;

class VehiculoService{
    
    public function add(Vehiculo $vehiculo){
        VehiculoValidator::validate($vehiculo);
        return VehiculoModel::create($vehiculo->toArray());
    }

    public function getVehiculos(){
        return VehiculoModel::get();
    }

    public function edit(Vehiculo $vehiculo, $id) {
        VehiculoValidator::validate($vehiculo);
        $vehiculoModel = VehiculoModel::find($id);
        if (!$vehiculoModel) {
            throw new \Exception("Vehiculo no encontrado");
        }
        $vehiculoModel->update($vehiculo->toArray());
        return $vehiculoModel;
    }

    public function search($term) {
        return VehiculoModel::where('placa', 'like', "%{$term}%")->get();
    }

}