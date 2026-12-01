<?php
namespace ingressos;

class Response
{
    public function init(string $uri)
    {
        if($uri !== '/')
        {
            throw new \Exception ("Uri não identificada, passada como parametro da função " . strtoupper( __FUNCTION__));
            return ['status' => 404];
        }
        $status = [
            'status' => 200,
            'mensagem' => 'Voce esta na rota home'
        ];
        $statusJson = json_encode($status, JSON_PRETTY_PRINT);
        return $statusJson;
    }
    
    public function health(array $env, string $uri)
    {
        if($uri != '/health')
        {
            throw new \Exception ("Uri não identificada, passada como parametro da função " . strtoupper( __FUNCTION__));
            return ['status' => 500];
        }

        if(!$env)
        {
            throw new \Exception ("Especifique as variáveis de ambiente antes de chamar a função " . strtoupper(__FUNCTION__));
            return ['status' => 500];
        }
         $status = [
            'status' => 200,
            'environment' => $env['environment'],
            'version' => $env['version'],
            'message' => 'Voce esta na rota saude'
        ];
        $statusJson = json_encode($status, JSON_PRETTY_PRINT);
        return $statusJson;
    }
}
