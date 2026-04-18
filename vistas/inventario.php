// Sección para agregar productos al deposito
<?php
// Incluimos la conexión a la base de datos, el encabezado y la barra de navegación.
include '../config/db.php';
include '../includes/header.php';
include '../includes/navbar.php';

// Lógica para agregar producto al inventario
if (isset($_POST['guardar_producto'])) {
    $nombre = $_POST['nombre_producto'];
    $cantidad = $_POST['cantidad'];
    $precio = $_POST['precio'];
    $descripcion = $_POST['descripcion'];

    $sql = "INSERT INTO inventario (nombre_producto, cantidad, precio, descripcion) 
            VALUES ('$nombre', '$cantidad', '$precio', '$descripcion')";

    if (mysqli_query($conexion, $sql)) {
        echo "<div class='alert alert-success mt-3 container'>Producto agregado al depósito.</div>";
    } else {
        echo "Error: " . mysqli_error($conexion);
    }
}
?>

<div class="container mt-4">
    <div class="row">
        <div class="col-md-4">
            <div class="card shadow border-success">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">Nuevo Producto</h5>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Nombre del Producto</label>
                            <input type="text" name="nombre_producto" class="form-control" required
                                placeholder="Ej: Resina A2">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Cantidad Inicial</label>
                            <input type="number" name="cantidad" class="form-control" required min="0">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Precio Unitario ($)</label>
                            <input type="number" step="0.01" name="precio" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Descripción</label>
                            <textarea name="descripcion" class="form-control" rows="2"></textarea>
                        </div>
                        <button type="submit" name="guardar_producto" class="btn btn-success w-100">Registrar
                            Producto</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0">Existencias en Depósito</h5>
                </div>
                <div class="card-body p-0">
                    <table class="table table-striped mb-0">
                        <thead>
                            <tr>
                                <th>Producto</th>
                                <th>Stock</th>
                                <th>Precio</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $query = "SELECT * FROM inventario ORDER BY nombre_producto ASC";
                            $resultado = mysqli_query($conexion, $query);
                            while ($row = mysqli_fetch_array($resultado)) {
                                // Alerta visual si hay poco stock
                                $badge_class = ($row['cantidad'] <= 5) ? 'bg-danger' : 'bg-success';
                                ?>
                                <tr>
                                    <td><strong><?php echo $row['nombre_producto']; ?></strong></td>
                                    <td><span class="badge <?php echo $badge_class; ?>"><?php echo $row['cantidad']; ?>
                                            unidades</span></td>
                                    <td>$<?php echo number_format($row['precio'], 2); ?></td>
                                    <td>
                                        <?php echo ($row['cantidad'] <= 5) ? '<small class="text-danger">Reponer pronto</small>' : '<small class="text-muted">Disponible</small>'; ?>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
// Incluimos el pie de página
include '../includes/footer.php'; ?>