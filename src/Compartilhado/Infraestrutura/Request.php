<?php
namespace ingressos\Compartilhado\Infraestrutura;

use ingressos\Compartilhado\Infraestrutura\Response;
 
class Request
{

    public static function method() : string 
    {
        return $_SERVER["REQUEST_METHOD"];
    }

    /**
     * @param array<string> $routes
     */
    public static function dispatch(array $routes, string $server) : void
    {
        $prefixCatalog = 'ingressos\\Catalogo\\Aplicacao\\';

        $routeFound = false;

        foreach ($routes as $route) {
            $pattern = '#^'. preg_replace('/{id}/', '([\w-]+)', $route['path']) .'$#';
            
            if (preg_match($pattern, $server, $matches) && $route['method'] == self::method()) {
                $routeFound = true;

                if ($route['method'] !== self::method()) {
                    Response::json([
                        'error'   => 'true',
                        'success' => 'false',
                        'message' => 'Method not allowed.'
                    ], http_response_code(Response::ERROR_405));
                    return;
                }

                [$catalog, $action] = explode('@', $route['action']);
                
                $catalog = $prefixCatalog . $catalog;
                
                $extendCatalog = new $catalog();
                $extendCatalog->$action();
            }
        }
        
        if (!$routeFound) {
            Response::json([
                'error'   => 'true',
                'success' => 'false',
                'message' => 'Route not found.'
            ], http_response_code(Response::ERROR_404));
            return;
        }
    }
}
