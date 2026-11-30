<?php

namespace App\Http\Controllers;

use App\Services\FichaDoacaoService;
use Illuminate\Http\Request;
use App\Services\DoadorService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class FichaDoacaoController extends Controller
{
    public function __construct(
        private readonly FichaDoacaoService $fichaDoacaoService,
        private readonly DoadorService $doadorService
    )
    {}

    public function createFichaDoacao(Request $request)
    {
        // doador_id pd vir de um findByCpf
        $dataValidado = $request->validate([
            'doador_id' => ['required_without:doador', 'nullable', 'string'],

            'doador' => ['required_without:doador_id', 'array'],
            'doador.pessoa' => ['required_with:doador', 'array'],
            'doador.pessoa.nome_pessoa' => ['required_with:doador', 'string'],
            'doador.pessoa.cpf' => ['required_with:doador', 'string'],
            'doador.pessoa.email' => ['required_with:doador', 'string', 'email'],
            'doador.doador' => ['required_with:doador', 'array'],
            'doador.doador.telefone' => ['required_with:doador', 'string'],

            'nome_acervo' => ['required', 'string'],
            'categoria_acervo' => ['required', 'string'],
            'estado_conservacao' => ['nullable', 'string'],

            'qnt_itens' => ['nullable', 'integer'],

            'dt_incorporacao' => ['nullable', 'date'],
            'dt_recebimento' => ['nullable', 'date'],
            'confirmado_em' => ['nullable', 'date'],

            'cor' => ['nullable', 'string'],
            'largura' => ['nullable', 'decimal:1,2'],
            'altura' => ['nullable', 'decimal:1,2'],

            'descricao' => ['nullable', 'string', 'max:50000'],
        ]);

        $funcionarioId = Auth::id();
        $registeredDoador = false;

        try {
            $fichaCriada = DB::transaction(function () use (&$dataValidado, $funcionarioId, &$registeredDoador) {
                if (empty($dataValidado['doador_id'])) {
                    $payloadDoador = $dataValidado['doador'];
                    $payloadDoador['doador']['funcionario_id'] = $funcionarioId;

                    $this->doadorService->createDoador($payloadDoador);

                    $dataValidado['doador_id'] = $payloadDoador['pessoa']['cpf'];
                    $registeredDoador = true;
                }

                unset($dataValidado['doador']);
                $dataValidado['funcionario_id'] = $funcionarioId;

                return $this->fichaDoacaoService->createFichaDoacao($dataValidado);
            });

            if ($fichaCriada) {
                return response()->json([
                    'success' => true,
                    'doadorRegistrado' => $registeredDoador,
                    'message' => 'Ficha criada com sucesso!',
                ], 201);
            }

            return response()->json([
                'success' => false,
                'doadorRegistrado' => $registeredDoador,
            ], 400);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'ERRO: ' . $e->getMessage(),
            ], 400);
        }
    }


    public function updateFichaDoacao(int $id, Request $request) {
        $dataValidado = $request->validate([
            'funcionario_id' => 'integer',
            'doador_id' => 'integer',

            'categoria_acervo' => 'string',
            'estado_conservacao' => 'string',
            'status_atual' => 'string',

            'qnt_itens' => 'integer',

            'dt_incorporacao' => 'date',
            'dt_recebimento' => 'date',
            'confirmado_em' => 'date',

            'cor' => 'string',
            'largura' => 'decimal:1,2',
            'altura' => 'decimal:1,2',

            'descricao' => ['string', 'max:50000']
        ]);

        $fichaId = $this->fichaDoacaoService->updateFichaDoacao($id, $dataValidado);

        if ($fichaId) {
            return response()->json([
                'success' => true,
                'id' => $fichaId
            ]);
        } else {
            return response()->json([
                'success' => false,
            ]);
        }
    }

    public function findFichaDoacaoById(int $id)
    {
        try {
            $fichaDoacao = $this->fichaDoacaoService->findFichaDoacaoById($id);

            return response()->json([
                'success' => true,
                'fichaRegistro' => $fichaDoacao
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => "ERRO: " . $e->getMessage(),
                'line' => $e->getFile() . ':' . $e->getLine()
            ], 500);
        }
    }

    public function getAllFichas()
    {
        return response()->json([
            'success' => true,
            'fichasRegistro' => $this->fichaDoacaoService->getAllFichas()
        ]);
    }

    public function deleteFichaDoacao(int $id) {
        try {
            $fichaDeletada = $this->fichaDoacaoService->deleteFichaDoacao($id);

            return response()->json([
                'success' => true,
                'ficha_deletada' => $fichaDeletada
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => "ERRO: " . $e->getMessage()
            ], 400);
        }
    }
}
