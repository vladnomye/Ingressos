<?php
namespace ingressos\Catalogo\Dominio;

class Setor
{
    public function __construct(
        public string $nome,
        public int $preco
    )
    {}
}
