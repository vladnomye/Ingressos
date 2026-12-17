<?php
namespace ingressos\Catalogo\Dominio;

use DateTimeImmutable;

class Sessao
{
    public DateTimeImmutable $date;

    public function __construct(
        string $date
    )
    {
        $this->date = new DateTimeImmutable($date);
    }
}
