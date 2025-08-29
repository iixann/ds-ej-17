<?php
namespace App\Models;

class LibroModel {
    
    public $Id;
    public $Titulo;
    public $Autor;
    public $AnioPublicacion;
    public $Editorial;
    public $Genero;

    public function obtenerTodos() {

        $l1 = new LibroModel();
        $l1 -> Id = '1';
        $l1 -> Titulo = 'Codigo Mourinho';
        $l1 -> Autor = 'Juan Carlos Villar';
        $l1 -> AnioPublicacion = '2012';
        $l1 -> Editorial = 'Grupo Planeta';
        $l1 -> Genero = 'Deporte';

        $l2 = new LibroModel();
        $l2 -> Id = '2';
        $l2 -> Titulo = 'Doctor y Campeón';
        $l2 -> Autor = 'Carlos Salvador Bilardo';
        $l2 -> AnioPublicacion = '2014';
        $l2 -> Editorial = 'Grupo Planeta';
        $l2 -> Genero = 'Deporte';

        $l3 = new LibroModel();
        $l3 -> Id = '3';
        $l3 -> Titulo = 'Bielsa Táctico';
        $l3 -> Autor = 'Athanasios Terzis';
        $l3 -> AnioPublicacion = '2009';
        $l3 -> Editorial = 'LibroFutbol';
        $l3 -> Genero = 'Deporte';
        
        $l4 = new LibroModel();
        $l4 -> Id = '4';
        $l4 -> Titulo = 'Gallardo Recargado';
        $l4 -> Autor = 'Diego Borinsky';
        $l4 -> AnioPublicacion = '2014';
        $l4 -> Editorial = 'Aguilar';
        $l4 -> Genero = 'Deporte';

        $l5 = new LibroModel();
        $l5 -> Id = '5';
        $l5 -> Titulo = 'Pep Guardiola la Metamorfosis';
        $l5 -> Autor = 'Martí Perarnau';
        $l5 -> AnioPublicacion = '2016';
        $l5 -> Editorial = 'Roca Editorial';
        $l5 -> Genero = 'Deporte';

        $libros = [$l1, $l2, $l3, $l4, $l5];


        return $libros;
    }

    
}