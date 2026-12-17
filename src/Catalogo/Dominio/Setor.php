<?php
namespace ingressos\Catalogo\Dominio;

class Setor
{

    public function __construct(
        public string $nome,
        public string $preco
    )
    {
        $this->preco = $this->formatPrice();
    }

    public function formatPrice(): string
    {
        return number_format($this->preco, 2, ",", ".");
    }
}
