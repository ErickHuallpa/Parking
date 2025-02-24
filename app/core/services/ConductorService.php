<?php 
namespace App\Core\Services;
use App\Core\Conductor;
use App\Models\ConductorModel;
use App\Core\Services\ConductorValidator;

class ConductorService{
    
    public function add(Conductor $conductor) {
        ConductorValidator::validate($conductor);
        return ConductorModel::create($conductor->toArray());
    }

    public function getConductores() {
        return ConductorModel::get();
    }

    public function edit(Conductor $conductor, $id) {
        ConductorValidator::validate($conductor);
        $conductorModel = ConductorModel::find($id);
        if (!$conductorModel) {
            throw new \Exception("Conductor no encontrado");
        }
        $conductorModel->update($conductor->toArray());
        return $conductorModel;
    }
    public function delete($id) {
        $conductorModel = ConductorModel::find($id);
        if (!$conductorModel) {
            throw new \Exception("Conductor no encontrado");
        }
        return $conductorModel->delete();
    }
    public function search($term) {
        return ConductorModel::where('email', 'like', "%{$term}%")->get();
    }
    
}