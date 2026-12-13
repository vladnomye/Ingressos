<?php
namespace ingressos\Catalogo\Aplicacao;

use ingressos\Compartilhado\Infraestrutura\Request;
use ingressos\Compartilhado\Infraestrutura\Response;

class Eventos
{
    public array $allowedEvents = [
        1 => [
        'id' => 1,
        'name' => 'Evento de Teste',
        'description' => 'Primeiro evento de teste permitido'
        ],
        2 => [
        'id' => 2,
        'name' => 'Segundo Evento de Teste',
        'description' => 'Segundo evento de teste permitido'
        ]
    ];

    public function index(Request $request, Response $response, string $matches) : void
    {

        if(!$this->allowedEvents[$matches])
            {
                $response::json([
                    'status' => $response::ERROR_404,
                    'message' => 'Evento nao encontrado.'
                ], $response::ERROR_404);
                return;
            }

        $response::json([
            'status' => $response::OK,
            'message' => 'Voce esta na rota eventos',
            'data' => $this->allowedEvents[$matches]
        ]);
    }

}
