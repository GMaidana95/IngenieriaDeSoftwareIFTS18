<?php
require_once __DIR__ . '/../config/database.php';

class PeliculaModel {
    private $conn;

    public function __construct() {
        $this->conn = Database::connect();
    }

    public function obtenerTodos() {
        $sql = "SELECT * FROM peliculas ORDER BY PELICULA_ID ASC";
        return $this->conn->query($sql);
    }

    public function obtenerPorId($id) {
        $sql = "SELECT * FROM peliculas WHERE PELICULA_ID = $id";
        return $this->conn->query($sql)->fetch_assoc();
    }

    public function crear($titulo, $genero, $ano, $puntuacion) {
        $stmt = $this->conn->prepare("INSERT INTO peliculas (TITULO, GENERO, ANO, PUNTUACION) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssii", $titulo, $genero, $ano, $puntuacion);
        return $stmt->execute();
    }

    public function actualizar($id, $titulo, $genero, $ano, $puntuacion) {
        $stmt = $this->conn->prepare("UPDATE peliculas SET TITULO=?, GENERO=?, ANO=?, PUNTUACION=? WHERE PELICULA_ID=?" );
        $stmt->bind_param("ssiii", $titulo, $genero, $ano, $puntuacion, $id);
        return $stmt->execute();
    }

    public function eliminar($id) {
        $stmt = $this->conn->prepare("DELETE FROM peliculas WHERE PELICULA_ID=?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
?>
