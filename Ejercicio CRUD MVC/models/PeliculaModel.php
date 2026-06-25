<?php
function obtenerPeliculas($conn) {
    $sql = "SELECT * FROM peliculas ORDER BY PELICULA_ID ASC";
    return mysqli_query($conn, $sql);
}

function obtenerPeliculaPorId($conn, $id) {
    $sql = "SELECT * FROM peliculas WHERE PELICULA_ID=$id";
    $resultado = mysqli_query($conn, $sql);
    return mysqli_fetch_assoc($resultado);
}

function agregarPelicula($conn, $titulo, $genero, $ano, $puntuacion) {
    $sql = "INSERT INTO peliculas (TITULO, GENERO, ANO, PUNTUACION)
            VALUES ('$titulo', '$genero', $ano, $puntuacion)";
    return mysqli_query($conn, $sql);
}

function actualizarPelicula($conn, $id, $titulo, $genero, $ano, $puntuacion) {
    $sql = "UPDATE peliculas 
            SET TITULO='$titulo', GENERO='$genero', ANO=$ano, PUNTUACION=$puntuacion
            WHERE PELICULA_ID=$id";
    return mysqli_query($conn, $sql);
}

function eliminarPelicula($conn, $id) {
    $sql = "DELETE FROM peliculas WHERE PELICULA_ID=$id";
    return mysqli_query($conn, $sql);
}
?>
