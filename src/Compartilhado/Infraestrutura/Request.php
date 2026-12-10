<?php
namespace ingressos\Compartilhado\Infraestrutura;

use ingressos\Compartilhado\Infraestrutura\Response;
 
class Request
{

    public static function method() : string 
    {
        return $_SERVER["REQUEST_METHOD"];
    }

    public static function getUri() : string
    {
        return $_SERVER['REQUEST_URI'];
    }

    public static function dispatch(array $routes)
    {
        $url = parse_url(self::getUri(), PHP_URL_PATH);
        
        $prefixCatalog = 'ingressos\\Catalogo\\Aplicacao\\';

        $routeFound = false;

        foreach ($routes as $route) {
            $pattern = '#^'. preg_replace('/{id}/', '([\w-]+)', $route['path']) .'$#';
            
            if (preg_match($pattern, $url, $matches) && $route['method'] == self::method()) {
                array_shift($matches);

                if ($route['method'] !== self::method()) {
                    http_response_code(Response::ERROR_403);
                }

                [$catalog, $action] = explode('@', $route['action']);
                
                $catalog = $prefixCatalog . $catalog;
                
                $extendCatalog = new $catalog();
                $extendCatalog->$action();
            }
        }
        if (!$routeFound) {
            http_response_code(Response::ERROR_404);
        }
    }
}
