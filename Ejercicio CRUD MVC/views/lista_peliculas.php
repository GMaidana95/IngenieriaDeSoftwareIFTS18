<table>
    <tr>
        <th>ID</th>
        <th>Título</th>
        <th>Género</th>
        <th>Año</th>
        <th>Puntuación</th>
        <th>Acciones</th>
    </tr>

    <?php while ($fila = mysqli_fetch_assoc($peliculas)): ?>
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
