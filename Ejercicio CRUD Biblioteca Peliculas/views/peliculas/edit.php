<?php require __DIR__ . '/../layout/header.php'; ?>

<h2>Editar película</h2>
<form method="post" action="index.php?action=update&id=<?php echo $pelicula['PELICULA_ID']; ?>">
    <label for="titulo">Título</label>
    <input type="text" id="titulo" name="titulo" value="<?php echo htmlspecialchars($pelicula['TITULO']); ?>" required>

    <label for="genero">Género</label>
    <input type="text" id="genero" name="genero" value="<?php echo htmlspecialchars($pelicula['GENERO']); ?>" required>

    <label for="ano">Año</label>
    <input type="number" id="ano" name="ano" min="1888" max="2100" value="<?php echo $pelicula['ANO']; ?>" required>

    <label for="puntuacion">Puntuación</label>
    <input type="number" id="puntuacion" name="puntuacion" min="1" max="10" value="<?php echo $pelicula['PUNTUACION']; ?>" required>

    <button type="submit">Actualizar</button>
    <a class="btn-link" href="index.php">Cancelar</a>
</form>

<?php require __DIR__ . '/../layout/footer.php'; ?>
