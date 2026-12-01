<?php declare(strict_types = 1);
namespace tests;

use PHPUnit\Framework\TestCase;
use ingressos\Response;

class StatusCodeTest extends TestCase
{
    private const envFalse =  [
        'environment' => 'dev', 
        'version' => '0.0.0'
        ];
    
    public function testCheckStatusCodeUnknowRoute()
    {
        $response = new Response;
        $statusTest = $response->init('/falseRoute');
        $this->assertEquals(404, $statusTest['status']);
    }

    public function testCheckStatusCodeHome()
    {
        $resposta = new Response;
        $statusTest = $resposta->init('/');
        $this->assertEquals(200, $statusTest['status']);
    }
    
    public function testCheckStatusBodyRouteHealth()
    {
        $response = new Response;
        $statusTest = $response->health(self::envFalse, '/health');
        $this->assertEquals(200, $statusTest['status']);
        $this->assertEquals('dev', $statusTest['environment']);
    }
}
