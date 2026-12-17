<?php
namespace ingressos;
require_once __DIR__ . '/Compartilhado/Infraestrutura/Routes.php';

error_reporting(E_ERROR | E_PARSE);

use ingressos\Compartilhado\Infraestrutura\Routes;
use ingressos\Compartilhado\Infraestrutura\Request;
use ingressos\Compartilhado\Infraestrutura\Router;

class Bootstrap {
    
    public function init() : void
    {
        Request::dispatch(Router::routes(), $_SERVER['REQUEST_URI'], $_SERVER['REQUEST_METHOD']);
    }
}
