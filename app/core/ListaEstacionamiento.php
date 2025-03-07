<?php 
namespace App\Core;
use App\Core\Estacionamiento;
use App\Core\Services\EstacionamientoService;
class ListaEstacionamiento{
    public function add(Estacionamiento $estacionamiento){
        $service = new EstacionamientoService();
        return $service->add($estacionamiento);
    }
    
    public function list(){
        $service = new EstacionamientoService();
        return $service->getEstacionamientos();
    }
    
    public function edit(Estacionamiento $estacionamiento, $id){
        $service = new EstacionamientoService();
        return $service->edit($estacionamiento, $id);
    }
    
    public function delete($id){
        $service = new EstacionamientoService();
        return $service->delete($id);
    }
    
    public function search($term){
        $service = new EstacionamientoService();
        return $service->search($term);
    }

}