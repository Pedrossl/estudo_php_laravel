<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Alimentos;
use Exception;
use Illuminate\Database\QueryException;

class AlimentosController extends Controller
{
    public function listarAlimentos(){
        try {
        $alimentos = Alimentos::all();
        return response() ->json($alimentos,200);
        }catch(Exception $e){
            return response()->json([
                'message' => 'Erro ao listar os alimentos',
                'error' => $e->getMessage()
            ],500);
        }
    }
    public function criarAlimento(Request $request){
        try {
            $request->validate([
                'nomeAlimento' => 'required|string|max:100',
                'tipoAlimento' => 'nullable|string|max:50',
                'quantidade' => 'required|integer|min:0'
            ]);
            $alimento = Alimentos::create([
                'nomeAlimento' => $request->nomeAlimento,
                'tipoAlimento' => $request->tipoAlimento,
                'quantidade' => $request->quantidade
            ]);
            return response()->json([
                'message' => 'Alimento criado com sucesso',
                'data' => $alimento
            ]);

        } catch (QueryException $e) {
            return response()->json([
                'message' => 'Erro ao criar o alimento',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    public function atualizarAlimento(Request $request, $id){
        try{
            $alimento = Alimentos::find($id);
            if(!$alimento){
                return response()->json([
                    'message' => 'Alimento não encontrado'
                ],404);
            }
            $alimento->update([
                'nomeAlimento' => $request->input('nomeAlimento', $alimento->nomeAlimento),
                'tipoAlimento' => $request->input('tipoAlimento', $alimento->tipoAlimento),
                'quantidade' => $request->input('quantidade', $alimento->quantidade)
            ]);
            return response()->json([
                'message' => 'Alimento atualizado com sucesso',
                'data' => $alimento
            ]);
        } catch (QueryException $e) {
            return response()->json([
                'message' => 'Erro ao atualizar o alimento',
                'error' => $e->getMessage()
            ], 500);

        }
    }
    public function deletarAlimento($id){
        try{
            $alimento = Alimentos::find($id);
            if(!$alimento){
                return response()->json([
                    'message' => 'Alimento não encontrado'
                ],404);
            }
            $alimento->delete();
            return response()->json([
                'message' => 'Alimento deletado com sucesso'
            ]);
        } catch (QueryException $e) {
            return response()->json([
                'message' => 'Erro ao deletar o alimento',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
