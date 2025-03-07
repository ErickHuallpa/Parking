<?php 
namespace App\Core;
use App\Core\Vehiculo;
use App\Core\Services\VehiculoService;
class ListaVehiculo{
    public function add(Vehiculo $vehiculo){
        $service = new VehiculoService();
        return $service->add($vehiculo);
    }
    
    public function list(){
        $service = new VehiculoService();
        return $service->getVehiculos();
    }
    
    public function edit(Vehiculo $vehiculo, $id){
        $service = new VehiculoService();
        return $service->edit($vehiculo, $id);
    }
    
    public function search($term){
        $service = new VehiculoService();
        return $service->search($term);
    }

}