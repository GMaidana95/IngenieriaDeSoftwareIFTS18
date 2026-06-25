<?php
require_once __DIR__ . '/../models/PeliculaModel.php';

class PeliculaController {
    private $model;

    public function __construct() {
        $this->model = new PeliculaModel();
    }

    public function index() {
        $peliculas = $this->model->obtenerTodos();
        require __DIR__ . '/../views/peliculas/index.php';
    }

    public function create() {
        require __DIR__ . '/../views/peliculas/create.php';
    }

    public function store() {
        $this->model->crear($_POST['titulo'], $_POST['genero'], $_POST['ano'], $_POST['puntuacion']);
        header("Location: index.php");
    }

    public function edit($id) {
        $pelicula = $this->model->obtenerPorId($id);
        require __DIR__ . '/../views/peliculas/edit.php';
    }

    public function update($id) {
        $this->model->actualizar($id, $_POST['titulo'], $_POST['genero'], $_POST['ano'], $_POST['puntuacion']);
        header("Location: index.php");
    }

    public function delete($id) {
        $this->model->eliminar($id);
        header("Location: index.php");
    }
}
?>
