<?php 
namespace App\Core\Services;
use App\Core\Administrador;
use App\Models\AdministradorModel;
use App\Core\Services\AdministradorValidator;

class AdministradorService{
    
    public function add(Administrador $administrador){
        AdministradorValidator::validate($administrador);
        return AdministradorModel::create($administrador->toArray());
    }
    public function getAdmins(){
        return AdministradorModel::get();
    }

    public function edit(Administrador $administrador, $id) {
        AdministradorValidator::validate($administrador);
        $administradorModel = AdministradorModel::find($id);
        if (!$administradorModel) {
            throw new \Exception("Administrador no encontrado");
        }
        $administradorModel->update($administrador->toArray());
        return $administradorModel;
    }
    public function delete($id) {
        $administradorModel = AdministradorModel::find($id);
        if (!$administradorModel) {
            throw new \Exception("Administrador no encontrado");
        }
        return $administradorModel->delete();
    }
    public function search($term) {
        return AdministradorModel::where('email', 'like', "%{$term}%")->get();
    }

}