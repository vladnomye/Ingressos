<?php
namespace ingressos\Catalogo\Aplicacao;

use ingressos\Compartilhado\Infraestrutura\Response;

class Home {

    public function index() : void
    {
        $status = [
            'status' => Response::OK,
            'message' => 'Voce esta na rota home'
        ];

        Response::json($status);
    }
}
