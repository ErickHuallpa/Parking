<?php 
namespace App\Core;
use App\Core\Administrador;
use App\Core\Services\AdministradorService;
class ListaAdministrador{
    public function add(Administrador $administrador){
        $service = new AdministradorService();
        return $service->add($administrador);
    }
    
    public function list(){
        $service = new AdministradorService();
        return $service->getAdmins();
    }
    
    public function edit(Administrador $administrador, $id){
        $service = new AdministradorService();
        return $service->edit($administrador, $id);
    }
    
    public function delete($id){
        $service = new AdministradorService();
        return $service->delete($id);
    }
    
    public function search($term){
        $service = new AdministradorService();
        return $service->search($term);
    }

}