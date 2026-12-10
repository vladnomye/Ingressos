<?php
namespace ingressos\Compartilhado\Infraestrutura;

use ingressos\Compartilhado\Infraestrutura\Router;

class Routes {

  public static function routes() : void
  {
    Router::get('/', 'Home@index');
    Router::get('/saude', 'Health@index');
    Router::get('/eventos/{id}', 'Eventos@index');
  }
}
