<?php
require_once("config/conexion.php");
require_once("models/PeliculaModel.php");

$accion = isset($_POST['accion']) ? $_POST['accion'] : '';

if ($accion == 'agregar') {
    agregarPelicula($conn, $_POST['titulo'], $_POST['genero'], $_POST['ano'], $_POST['puntuacion']);
}

if ($accion == 'editar') {
    actualizarPelicula($conn, $_POST['id'], $_POST['titulo'], $_POST['genero'], $_POST['ano'], $_POST['puntuacion']);
}

if ($accion == 'eliminar') {
    eliminarPelicula($conn, $_POST['id']);
}

$pelicula_editar = null;
if ($accion == 'seleccionar') {
    $pelicula_editar = obtenerPeliculaPorId($conn, $_POST['id']);
}

$peliculas = obtenerPeliculas($conn);
require("views/form_pelicula.php");
require("views/lista_peliculas.php");
?>
