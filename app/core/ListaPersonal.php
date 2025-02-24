<?php 
namespace App\Core;
use App\Core\Personal;
use App\Core\Services\PersonalService;
class ListaPersonal{
    public function add(Personal $personal){
        $service = new PersonalService();
        return $service->add($personal);
    }
    
    public function list(){
        $service = new PersonalService();
        return $service->getPersonal();
    }
    
    public function edit(Personal $personal, $id){
        $service = new PersonalService();
        return $service->edit($personal, $id);
    }
    
    public function delete($id){
        $service = new PersonalService();
        return $service->delete($id);
    }
    
    public function search($term){
        $service = new PersonalService();
        return $service->search($term);
    }

}