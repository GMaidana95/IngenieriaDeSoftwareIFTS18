<?php
$host = "localhost";
$user = "root";
$pass = "root";
$dbname = "crud_peliculas";

$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die("Error de conexión: " . mysqli_connect_error());
}
?>
