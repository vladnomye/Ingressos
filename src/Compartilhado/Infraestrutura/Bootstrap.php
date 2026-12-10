<?php
namespace ingressos\Compartilhado\Infraestrutura;

error_reporting(E_ERROR | E_PARSE);

use ingressos\Compartilhado\Infraestrutura\Routes;
use ingressos\Compartilhado\Infraestrutura\Request;
use ingressos\Compartilhado\Infraestrutura\Router;

class Bootstrap {
    
    public function init() : void
    {
        Routes::routes();
        Request::dispatch(Router::routes(), $_SERVER['REQUEST_URI']);
    }
}
