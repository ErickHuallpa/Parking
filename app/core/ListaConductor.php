<?php 
namespace App\Core;
use App\Core\Conductor;
use App\Core\Services\ConductorService;
class ListaConductor{
    public function add(Conductor $conductor){
        $service = new ConductorService();
        return $service->add($conductor);
    }
    
    public function list(){
        $service = new ConductorService();
        return $service->getConductores();
    }
    
    public function edit(Conductor $conductor, $id){
        $service = new ConductorService();
        return $service->edit($conductor, $id);
    }
    
    public function delete($id){
        $service = new ConductorService();
        return $service->delete($id);
    }
    
    public function search($term){
        $service = new ConductorService();
        return $service->search($term);
    }

}