<?php require __DIR__ . '/../layout/header.php'; ?>

<h2>Agregar película</h2>
<form method="post" action="index.php?action=store">
    <label for="titulo">Título</label>
    <input type="text" id="titulo" name="titulo" required>

    <label for="genero">Género</label>
    <input type="text" id="genero" name="genero" required>

    <label for="ano">Año</label>
    <input type="number" id="ano" name="ano" min="1888" max="2100" required>

    <label for="puntuacion">Puntuación</label>
    <input type="number" id="puntuacion" name="puntuacion" min="1" max="10" required>

    <button type="submit">Guardar</button>
    <a class="btn-link" href="index.php">Cancelar</a>
</form>

<?php require __DIR__ . '/../layout/footer.php'; ?>
