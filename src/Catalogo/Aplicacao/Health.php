<?php
namespace ingressos\Catalogo\Aplicacao;

use ingressos\Compartilhado\Infraestrutura\Request;
use ingressos\Compartilhado\Infraestrutura\Response;
use Dotenv\Dotenv;

class Health {
    
    public static function env() : array
    {
        $dotenv = Dotenv::createImmutable(__DIR__ . '/../../..');
        $dotenv->load();

        $environment = $_ENV['ENVIRONMENT'];
        $appVersion = $_ENV['APP_VERSION'];

        return $env = [
            'version' => $appVersion, 
            'environment' => $environment
        ];
    }
   
    public function index(Request $request, Response $response) : void
    {
        $env = self::env();

        $response::json([
            'status' => $response::OK,
            'environment' => $env['environment'],
            'version' => $env['version'],
            'message' => 'Voce esta na rota saude'
        ], $response::OK);
    }
}
