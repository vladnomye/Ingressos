<?php
namespace ingressos\Catalogo\Infraestrutura;

use ingressos\Catalogo\Dominio\Local;
use ingressos\Catalogo\Dominio\Setor;
use ingressos\Catalogo\Dominio\Sessao;
use ingressos\Catalogo\Dominio\StatusSessao;

class EventosEmMemoria
{
    public function getAllowedEvents() : array
    {
        return $allowedEvents = [
            1 => [
            'id' => 1,
            'name' => 'Evento de Teste',
            'local' => new Local(
                nome: 'Local 1',
                cidade: 'Acreuna',
                capacidade: '10 Pessoas'
            ),
            'sector' => new Setor(
                nome: 'Setor 1',
                preco: '800.19'
            ),
            'session' => new Sessao('01-12-2026'),
            'status' => StatusSessao::Disponivel,
            'description' => 'Primeiro evento de teste permitido'
            ],

            2 => [
            'id' => 2,
            'name' => 'Segundo Evento de Teste',
            'local' => new Local(
                nome: 'Local 2',
                cidade: 'Goiania',
                capacidade: '20 Pessoas'
            ),
            'sector' => new Setor(
                nome: 'Setor 2',
                preco: '100.50'
            ),
            'session' => new Sessao('11-01-2027'),
            'status' => StatusSessao::Esgotado,
            'description' => 'Segundo evento de teste permitido'
            ]
        ];
    }
    
}
