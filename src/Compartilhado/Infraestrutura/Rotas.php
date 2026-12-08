<?php
namespace ingressos\Compartilhado\Infraestrutura;

use ingressos\Catalogo\Infraestrutura\Http\Response;

class Rotas{

    public static function rotas(array $env)
    {
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $response = new Response;

        switch ($uri) {
            
            case '/' :
                $responseUrl = $response->home($uri);
                $response->setHeaders("Content-Type", Response::CONTENT_TYPE_JSON);
                echo $responseUrl;
                break;

            case '/saude' :
                $responseUrl = $response->health($env, $uri);
                $response->setHeaders("Content-Type", Response::CONTENT_TYPE_JSON);
                echo $responseUrl;
                break;
            
            default : 
                $response->setHttpCode(Response::ERROR_404);
        }
    }
}