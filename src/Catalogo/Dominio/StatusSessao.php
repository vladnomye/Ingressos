<?php
namespace ingressos\Catalogo\Dominio;

enum StatusSessao: string
{
    case Disponivel = 'Disponivel';
    case Esgotado = 'Esgotado';
}
