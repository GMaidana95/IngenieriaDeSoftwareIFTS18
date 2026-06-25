<?php require __DIR__ . '/../layout/header.php'; ?>

<h2>Listado de películas</h2>
<a class="btn-link" href="index.php?action=create">Agregar película</a>

<table>
    <tr>
        <th>ID</th>
        <th>Título</th>
        <th>Género</th>
        <th>Año</th>
        <th>Puntuación</th>
        <th>Acciones</th>
    </tr>

    <?php while ($fila = $peliculas->fetch_assoc()): ?>
    <tr>
        <td><?php echo $fila['PELICULA_ID']; ?></td>
        <td><?php echo htmlspecialchars($fila['TITULO']); ?></td>
        <td><?php echo htmlspecialchars($fila['GENERO']); ?></td>
        <td><?php echo $fila['ANO']; ?></td>
        <td><?php echo $fila['PUNTUACION']; ?></td>
        <td class="actions">
            <a class="btn-link" href="index.php?action=edit&id=<?php echo $fila['PELICULA_ID']; ?>">Editar</a>
            <a class="btn-link delete" href="index.php?action=delete&id=<?php echo $fila['PELICULA_ID']; ?>" onclick="return confirm('¿Desea eliminar esta película?');">Eliminar</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>

<?php require __DIR__ . '/../layout/footer.php'; ?>
