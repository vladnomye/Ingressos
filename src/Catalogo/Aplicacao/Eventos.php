<?php
namespace ingressos\Catalogo\Aplicacao;

use ingressos\Compartilhado\Infraestrutura\Response;

class Eventos
{
    public function index() : void
    {
        $status = [
            'status'=> Response::OK,
            'message'=> 'Voce esta na rota eventos.'
        ];

        Response::json($status);
    }
}
