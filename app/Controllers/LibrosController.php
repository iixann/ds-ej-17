<?php
namespace App\Controllers;
use App\Models\LibroModel;

class LibrosController {
    private $model;

    public function __construct() {
        $this->model = new LibroModel();
    }

    public function index() {
        $libros = $this->model->obtenerTodos();
        require '../app/Views/Libro/index.php';
    }

   
}