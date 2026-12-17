<?php
namespace ingressos\Catalogo\Dominio;

use ingressos\Compartilhado\Infraestrutura\Request;
use ingressos\Compartilhado\Infraestrutura\Response;

interface Eventos
{
    public function index(Request $request, Response $response):void;
    public function search(Request $request, Response $response, string $matches):void;
}
