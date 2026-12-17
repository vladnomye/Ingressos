<?php
namespace ingressos\Catalogo\Aplicacao;

use ingressos\Compartilhado\Infraestrutura\Request;
use ingressos\Compartilhado\Infraestrutura\Response;

class Home {

    public function index(Request $request, Response $response) : void
    {
        $response::json([
            'status' => $response::OK,
            'message' => 'Voce esta na rota home',
        ],$response::OK);
    }
}
