<?php
namespace ingressos\Compartilhado\Infraestrutura;

class Request
{
    public static array $allowedMethods = [
        'GET', 'POST', 'UPDATE', 'DELETE'
    ];

    public static function dispatch(array $routes, string $server, string $urlMethod)
    {
        $prefixCatalog = 'ingressos\\Catalogo\\Aplicacao\\';
     
        $server !== '/' && $server = rtrim($server, '/');
        
        $routeFound = false;

        foreach ($routes as $route) {
            $pattern = '#^'. preg_replace('/{id}/', '([\w-]+)', $route['path']) .'$#';

            if (preg_match($pattern, $server, $matches) && in_array($route['method'], self::$allowedMethods)) {
                array_shift($matches);
                $routeFound = true;

                if ($route['method'] !== $urlMethod) {
                    Response::json([
                        'error'   => 'true',
                        'success' => 'false',
                        'message' => 'Metodo nao permitido.'
                    ], http_response_code(Response::ERROR_405));
                    return;
                }
                
                [$catalog, $action] = explode('@', $route['action']);
                $matches = $matches[0];
                       
                $catalog = $prefixCatalog . $catalog;
                
                $extendCatalog = new $catalog();
                $extendCatalog->$action(new Request, new Response, $matches);
            }
        }
        
        if (!$routeFound) {
            Response::json([
                'error'   => 'true',
                'success' => 'false',
                'message' => 'Rota nao encontrada.'
            ], http_response_code(Response::ERROR_404));
            return;
        }
    }
}
