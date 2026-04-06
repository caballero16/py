<?php
include_once 'models/libro.php';

class LibroController{
    public function index(){
        $model = new libro();
        $libros = $model->getlibros();
        include 'views/libros.php';
    }
}