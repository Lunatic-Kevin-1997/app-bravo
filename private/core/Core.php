<?php

class Core
{
    public function __construct()
    {

        $rutas = require_once RUTA_APP . '/config/rutas.php';

        $url = '';

        if(isset($_GET['url']))
        {
            $url = trim($_GET['url'], '/');
        }

        if(isset($rutas[$url]))
        {
            $controlador = $rutas[$url][0];

            $metodo = $rutas[$url][1];

            $objeto = new $controlador();

            $objeto->$metodo();

            return;
        }

        $pagina = new Paginas();

        $pagina->index();

    }
}