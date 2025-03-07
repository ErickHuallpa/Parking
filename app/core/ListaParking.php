<?php 
namespace App\Core;
use App\Core\Parking;
use App\Core\Services\ParkingService;
class ListaParking{
    public function add(Parking $parking){
        $service = new ParkingService();
        return $service->add($parking);
    }
    
    public function list(){
        $service = new ParkingService();
        return $service->getParkings();
    }
    
    public function edit(Parking $parking, $id){
        $service = new ParkingService();
        return $service->edit($parking, $id);
    }

    public function findID($id){
        $service = new ParkingService();
        return $service->findID($id);
    }

}