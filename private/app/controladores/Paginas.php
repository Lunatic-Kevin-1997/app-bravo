<?php

class Paginas extends Controlador{
    public function index(){
        $datos = [
            'titulo' => 'Inicio'
        ];

        $this-> vista('paginas/inicio',$datos);
    }

    public function servicios(){
        $datos = [
            'titulo' => 'Servicios'
        ];
        $this-> vista('paginas/servicios', $datos);
    }

    public function contacto(){
        $datos = [
            'titulo' => 'Contacto'
        ];
        $this-> vista('paginas/contacto', $datos);
    }

    public function nosotros(){
        $datos = [
            'titulo' => 'Nosotros',
            'descripcion' => 'Conoce nuestra historia y nuestros valores'
        ];

        $this-> vista('paginas/nosotros', $datos);
    }
}