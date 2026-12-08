<?php
namespace ingressos\Compartilhado\Infraestrutura;

use ingressos\Compartilhado\Infraestrutura\Rotas;
use Dotenv\Dotenv;

class Bootstrap {

    public static function init()
    {
        $dotenv = Dotenv::createImmutable(__DIR__ . '/../../..');
        $dotenv->load();

        $environment = $_ENV['ENVIRONMENT'];
        $appVersion = $_ENV['APP_VERSION'];

        $env = [
            'version' => $appVersion, 
            'environment' => $environment
        ];
        
        Rotas::rotas($env);
    }
}