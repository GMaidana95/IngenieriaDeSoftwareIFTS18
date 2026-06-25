<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Biblioteca de Películas MVC</title>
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
        input[type=text], input[type=number] {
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
        .flex-row {
            display: flex;
            gap: 10px;
        }
        .flex-row > div {
            flex: 1;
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
            padding: 8px 10px;
        }
        .acciones button.eliminar {
            background-color: #b33939;
        }
    </style>
</head>
<body>

<h1>Biblioteca de Películas</h1>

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
