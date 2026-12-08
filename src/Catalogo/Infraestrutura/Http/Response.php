<?php
namespace ingressos\Catalogo\Infraestrutura\Http;

class Response
{
    private array $headers;
    private int $httpCode;
    private string $contentType;

    const CONTENT_TYPE_HTML = "text/html";
    const CONTENT_TYPE_JSON = "application/json";
    
    const OK = 200;
    const ERROR_404 = 404;
    const ERROR_500 = 500;

    public function __construct(string $contentType = "text/html", int $httpCode = self::OK)
    {
        $this->contentType = $contentType;
        $this->setHeaders("Content-Type", $contentType);
        $this->setHttpCode($httpCode);
    }

    public function setHeaders(string $key, string $value)
    {
        $this->headers[$key] = $value;
        header("$key: $value");
    }

    public function setHttpCode(int $httpCode)
    {
        $this->httpCode = $httpCode;
        http_response_code($httpCode);
    }

    public function home(string $uri)
    {
        if($uri !== '/')
        {
            throw new \Exception ("Uri não identificada, passada como parametro da função " . strtoupper( __FUNCTION__));
            return ['status' => self::ERROR_404];
        }

        $status = [
            'status' => self::OK,
            'message' => 'Voce esta na rota home'
        ];

        $statusJson = json_encode($status, JSON_PRETTY_PRINT);
        return $statusJson;
    }
    
    public function health(array $env, string $uri)
    {
        if($uri != '/saude')
        {
            throw new \Exception ("Uri não identificada, passada como parametro da função " . strtoupper( __FUNCTION__));
            return ['status' => self::ERROR_500];
        }

        if(!$env)
        {
            throw new \Exception ("Especifique as variáveis de ambiente antes de chamar a função " . strtoupper(__FUNCTION__));
            return ['status' => self::ERROR_500];
        }
         $status = [
            'status' => self::OK,
            'environment' => $env['environment'],
            'version' => $env['version'],
            'message' => 'Voce esta na rota saude'
        ];
        $statusJson = json_encode($status, JSON_PRETTY_PRINT);
        return $statusJson;
    }
}
