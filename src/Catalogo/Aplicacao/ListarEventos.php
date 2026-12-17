<?php
namespace ingressos\Catalogo\Aplicacao;

use ingressos\Compartilhado\Infraestrutura\Request;
use ingressos\Compartilhado\Infraestrutura\Response;

use ingressos\Catalogo\Infraestrutura\EventosEmMemoria;

use ingressos\Catalogo\Dominio\Eventos;

class ListarEventos implements Eventos
{
    private EventosEmMemoria $eventos;

    public function __construct()
    {
        $this->eventos = new EventosEmMemoria;
    }

    public function index(Request $request, Response $response) : void
    {
        $response::json([
            'status' => $response::OK,
            'message' => 'Voce esta na rota eventos',
            'data' => $this->eventos->getAllowedEvents()
        ]);
    }

    public function search(Request $request, Response $response, string $matches) : void
    {
        $eventos = $this->eventos->getAllowedEvents();

        if(!$eventos[$matches])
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
            'data' => $eventos[$matches]
        ]);
    }
}
