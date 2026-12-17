<?php
namespace ingressos\Catalogo\Dominio;

final readonly class Local
{
    public function __construct(
        public string $nome,
        public string $cidade,
        public string $capacidade
    )
    {}
}
