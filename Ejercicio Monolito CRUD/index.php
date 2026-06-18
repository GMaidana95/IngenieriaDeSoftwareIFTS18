<?php
// =============================================
// CONFIGURACIÓN DE CONEXIÓN A BASE DE DATOS
// =============================================
$host = "localhost";
$user = "root";
$pass = "root";
$dbname = "crud_peliculas";

$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die("Error de conexión: " . mysqli_connect_error());
}

// =============================================
// MANEJO DE ACCIONES CRUD
// =============================================
$accion = isset($_POST['accion']) ? $_POST['accion'] : '';

if ($accion == 'agregar') {
    $titulo = $_POST['titulo'];
    $genero = $_POST['genero'];
    $ano = (int) $_POST['ano'];
    $puntuacion = (int) $_POST['puntuacion'];

    $sql = "INSERT INTO peliculas (TITULO, GENERO, ANO, PUNTUACION) 
            VALUES ('$titulo', '$genero', $ano, $puntuacion)";
    mysqli_query($conn, $sql);
}

if ($accion == 'eliminar') {
    $id = (int) $_POST['id'];
    $sql = "DELETE FROM peliculas WHERE PELICULA_ID=$id";
    mysqli_query($conn, $sql);
}

if ($accion == 'editar') {
    $id = (int) $_POST['id'];
    $titulo = $_POST['titulo'];
    $genero = $_POST['genero'];
    $ano = (int) $_POST['ano'];
    $puntuacion = (int) $_POST['puntuacion'];

    $sql = "UPDATE peliculas 
            SET TITULO='$titulo', GENERO='$genero', ANO=$ano, PUNTUACION=$puntuacion
            WHERE PELICULA_ID=$id";
    mysqli_query($conn, $sql);
}

$pelicula_editar = null;
if ($accion == 'seleccionar') {
    $id = (int) $_POST['id'];
    $resultado = mysqli_query($conn, "SELECT * FROM peliculas WHERE PELICULA_ID=$id");
    $pelicula_editar = mysqli_fetch_assoc($resultado);
}

// =============================================
// CONSULTA DE LISTADO DE PELÍCULAS
// =============================================
$resultado = mysqli_query($conn, "SELECT * FROM peliculas ORDER BY PELICULA_ID ASC");
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>CRUD de Películas con MySQL</title>
<style>
    body {
        font-family: "Segoe UI", Arial, sans-serif;
        margin: 40px;
        background-color: #f4f6f8;
        color: #333;
    }
    h1 {
        color: #0a3d62;
        text-align: center;
        margin-bottom: 20px;
    }
    form {
        background: white;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        width: 420px;
        margin: auto;
    }
    input[type=text], input[type=number], select {
        width: 100%;
        padding: 8px;
        margin-bottom: 10px;
        border: 1px solid #ccc;
        border-radius: 5px;
    }
    button {
        background-color: #0a3d62;
        color: white;
        padding: 10px 14px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
    }
    button:hover {
        background-color: #1e5799;
    }
    table {
        width: 95%;
        margin: 30px auto;
        border-collapse: collapse;
        background-color: white;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    th, td {
        border: 1px solid #ddd;
        padding: 10px;
        text-align: left;
    }
    th {
        background-color: #0a3d62;
        color: white;
    }
    .acciones form {
        display: inline;
    }
    .acciones button {
        background-color: #38ada9;
        margin-right: 4px;
    }
    .acciones button.eliminar {
        background-color: #b33939;
    }
    .flex-row {
        display: flex;
        gap: 10px;
    }
    .flex-row > div {
        flex: 1;
    }
</style>
</head>
<body>

<h1>CRUD de Películas</h1>

<form method="post">
    <input type="hidden" name="id" value="<?php echo $pelicula_editar ? $pelicula_editar['PELICULA_ID'] : ''; ?>">

    <label>Título:</label><br>
    <input type="text" name="titulo" required value="<?php echo $pelicula_editar ? htmlspecialchars($pelicula_editar['TITULO']) : ''; ?>"><br>

    <label>Género:</label><br>
    <input type="text" name="genero" required value="<?php echo $pelicula_editar ? htmlspecialchars($pelicula_editar['GENERO']) : ''; ?>"><br>

    <div class="flex-row">
        <div>
            <label>Año:</label><br>
            <input type="number" name="ano" min="1888" max="2100" required value="<?php echo $pelicula_editar ? $pelicula_editar['ANO'] : ''; ?>">
        </div>
        <div>
            <label>Puntuación:</label><br>
            <input type="number" name="puntuacion" min="1" max="10" required value="<?php echo $pelicula_editar ? $pelicula_editar['PUNTUACION'] : ''; ?>">
        </div>
    </div>

    <?php if ($pelicula_editar): ?>
        <button type="submit" name="accion" value="editar">💾 Guardar Cambios</button>
        <button type="button" onclick="window.location='index.php'">↩️ Cancelar</button>
    <?php else: ?>
        <button type="submit" name="accion" value="agregar">➕ Agregar Película</button>
    <?php endif; ?>
</form>

<table>
    <tr>
        <th>ID</th>
        <th>Título</th>
        <th>Género</th>
        <th>Año</th>
        <th>Puntuación</th>
        <th>Acciones</th>
    </tr>

    <?php while ($fila = mysqli_fetch_assoc($resultado)): ?>
    <tr>
        <td><?php echo $fila['PELICULA_ID']; ?></td>
        <td><?php echo htmlspecialchars($fila['TITULO']); ?></td>
        <td><?php echo htmlspecialchars($fila['GENERO']); ?></td>
        <td><?php echo $fila['ANO']; ?></td>
        <td><?php echo $fila['PUNTUACION']; ?></td>
        <td class="acciones">
            <form method="post">
                <input type="hidden" name="id" value="<?php echo $fila['PELICULA_ID']; ?>">
                <button type="submit" name="accion" value="seleccionar">✏️ Editar</button>
            </form>
            <form method="post" onsubmit="return confirm('¿Desea eliminar esta película?');">
                <input type="hidden" name="id" value="<?php echo $fila['PELICULA_ID']; ?>">
                <button type="submit" name="accion" value="eliminar" class="eliminar">🗑️ Eliminar</button>
            </form>
        </td>
    </tr>
    <?php endwhile; ?>
</table>

</body>
</html>
