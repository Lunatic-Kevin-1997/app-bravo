<?php

class Controlador{
    public function vista($vista, $datos = []){
        require_once RUTA_APP . '/app/vistas/' . $vista . '.php';
    }
}