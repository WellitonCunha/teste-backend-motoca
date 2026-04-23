<?php

namespace App\Services;

use App\Http\Requests\VehicleRequest;
use App\Models\Vehicle;
use App\Traits\ApiResponseTrait;

class VehicleService {

    use ApiResponseTrait;

    public function getAll() {

        try {
            $vehicles = Vehicle::all();

            if($vehicles->count() > 0) {
                return $this->success($vehicles, 'Todos os veículos', 200);
            }

            return $this->error('Sem veículos cadastrados', 404);
            
        } catch (\Exception $e) {
            
            return $this->error('Falha ao listar veículos' . $e->getMessage(), 500);
        }

    }

    public function registerVehicle(VehicleRequest $request) {

        $request->validated();

        try {
            $newVehicle = Vehicle::create($request->all());
            return $this->success($newVehicle, 'Veículo cadastrado', 201);
            
        } catch (\Exception $e) {
            
            return $this->error('Falha ao cadastrar veículo' . $e->getMessage(), 500);

        }

    }

    public function findVehicle($id) {

        try {
            $vehicle = Vehicle::find($id);

            if(is_null($vehicle)){
                return $this->error("Veículo de id: $id não encontrado!", 404);
            }
             
            return $this->success($vehicle, 'Veículo encontrado', 200);
            
        } catch (\Exception $e) {
            
            return $this->error('Falha ao buscar veículo' . $e->getMessage(), 500);
        }

    }

    public function updateVehicle(VehicleRequest $request, $id) {

        try {
            $validatedData = $request->validated();
            
            $vehicle =  Vehicle::find($id);

            if(is_null($vehicle)){
                return $this->error("Veículo de id: $id não encontrado!", 404);
            }
            
            $vehicle->update($validatedData);
            return $this->success($vehicle, 'Veículo atualizado com sucesso', 200);
            
        } catch (\Exception $e) {
            
            return $this->error("Não foi possível atualizar veículo de id: $id" . $e->getMessage(), 404);
        }

    }

    public function deleteVehicle($id) {

        try {
            $vehicle =  Vehicle::find($id);

            if(is_null($vehicle)){
                return $this->error("Veículo de id: $id não encontrado!", 404);
            }

            $vehicle->delete();
            return $this->success(null, 'Veículo deletado com sucesso', 200);
            
        } catch (\Exception $e) {
            
            return $this->error("Não foi possível deletar veículo de id: $id", 404);
        }

    }

}