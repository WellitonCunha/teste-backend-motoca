<?php

namespace App\Services;

use App\Http\Requests\LeadsRequest;
use App\Models\Leads;
use App\Traits\ApiResponseTrait;

class LeadsService {

    use ApiResponseTrait;

    public function getAll() {

        try {
            $leads = Leads::all();

            if($leads->count() > 0) {
                return $this->success($leads, 'Todos os clientes', 200);
            }

            return $this->error('Sem clientes cadastrados', 404);
            
        } catch (\Exception $e) {
            
            return $this->error('Falha ao listar clientes' . $e->getMessage(), 500);
        }

    }

    public function registerLeads(LeadsRequest $request) {

        $request->validated();

        try {
            $newleads = Leads::create($request->all());
            return $this->success($newleads, 'Cliente cadastrado', 201);
            
        } catch (\Exception $e) {
            
            return $this->error('Falha ao cadastrar cliente' . $e->getMessage(), 500);

        }

    }

    public function findLeads($id) {

        try {
            $leads = Leads::find($id);

            if(is_null($leads)){
                return $this->error("Cliente de id: $id não encontrado!", 404);
            }
             
            return $this->success($leads, 'Cliente encontrado', 200);
            
        } catch (\Exception $e) {
            
            return $this->error('Falha ao buscar Cliente' . $e->getMessage(), 500);
        }

    }

    public function updateLeads(LeadsRequest $request, $id) {
        
        try {

            $dadosValidados = $request->validated();
            
            $leads =  Leads::find($id);

            if(is_null($leads)){
                return $this->error("Cliente de id: $id não encontrado!", 404);
            }
            
            $leads->update($dadosValidados);
            return $this->success($leads, 'Cliente atualizado com sucesso', 200);
            
        } catch (\Exception $e) {
            
            return $this->error("Não foi possível atualizar Cliente de id: $id" . $e->getMessage(), 404);
        }

    }

    public function deleteLeads($id) {

        try {
            $leads =  Leads::find($id);

            if(is_null($leads)){
                return $this->error("Cliente de id: $id não encontrado!", 404);
            }

            $leads->delete();
            return $this->success(null, 'Cliente deletado com sucesso', 200);
            
        } catch (\Exception $e) {
            
            return $this->error("Não foi possível deletar Cliente de id: $id", 404);
        }

    }

}