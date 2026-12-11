<?php
namespace ingressos\Compartilhado\Infraestrutura;

class Router {

    private static array $routes = [];

    public static function get(string $path, string $action) : void
    {
        self::$routes[] = [
            'path'   => $path,
            'action' => $action,
            'method' => 'GET',
        ];
    }

    public static function post(string $path, string $action) : void
    {
        self::$routes[] = [
            'path'   => $path,
            'action' => $action,
            'method' => 'POST',
        ];
    }

    public static function update(string $path, string $action) : void
    {
        self::$routes[] = [
            'path'   => $path,
            'action' => $action,
            'method' => 'UPDATE',
        ];
    }

    public static function delete(string $path, string $action) : void
    {
        self::$routes[] = [
            'path'   => $path,
            'action' => $action,
            'method' => 'DELETE',
        ];
    }

    public static function routes() : array
    {
        return self::$routes;
    }
}
