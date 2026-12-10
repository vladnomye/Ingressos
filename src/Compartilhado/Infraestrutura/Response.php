<?php
namespace ingressos\Compartilhado\Infraestrutura;

class Response
{
    public int $httpCode;

    public const CONTENT_TYPE_HTML = "Content-Type: text/html";
    public const CONTENT_TYPE_JSON = "Content-Type: application/json";
    
    public const OK = 200;
    public const ERROR_404 = 404;
    public const ERROR_403 = 403;
    public const ERROR_500 = 500;

    /**
     * @param array<string> $data
     */
    public static function json(array $data) : void
    { 
        header(self::CONTENT_TYPE_JSON);
        echo json_encode($data, JSON_PRETTY_PRINT);
    }
}
