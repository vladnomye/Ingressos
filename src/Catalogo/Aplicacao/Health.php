<?php
namespace ingressos\Catalogo\Aplicacao;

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
   
    public function index() : void
    {
        $env = self::env();

         $status = [
            'status' => Response::OK,
            'environment' => $env['environment'],
            'version' => $env['version'],
            'message' => 'Voce esta na rota saude'
        ];
        Response::json($status);
    }
}
