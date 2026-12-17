<?php
use ingressos\Compartilhado\Infraestrutura\Router;

use ingressos\Catalogo\Aplicacao\Home;
use ingressos\Catalogo\Aplicacao\Health;
use ingressos\Catalogo\Aplicacao\Eventos;

Router::get('/',  Home::class .'@index');
Router::get('/saude', Health::class .'@index');
Router::get('/eventos', Eventos::class .'@index');
Router::get('/eventos/{id}', Eventos::class .'@search');
