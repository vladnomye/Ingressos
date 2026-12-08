<?php
namespace ingressos\Catalogo\Infraestrutura\Http;

class Request
{
    private array $getParams;
    private array $postParams;
    private string $body;
    private array $headers;
    private string $uri;
    private string $method;

    public function __construct()
    {
        $this->getParams = $_GET ?? [];
        $this->postParams = $_POST ?? [];
        $this->body = "";
        $this->headers = getAllHeaders();
        $this->uri = $_SERVER["REQUEST_URI"];
        $this->method = $_SERVER["REQUEST_METHOD"];
    }
}
