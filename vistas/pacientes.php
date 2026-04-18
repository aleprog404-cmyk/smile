<?php
// Incluimos la conexión a la base de datos, el encabezado y la barra de navegación.
include '../config/db.php';
include '../includes/header.php';
include '../includes/navbar.php';

// Lógica para guardar un paciente en la base de datos
if (isset($_POST['guardar_paciente'])) {
    $nombre = $_POST['nombre'];
    $telefono = $_POST['telefono'];
    $email = $_POST['email'];

    $sql = "INSERT INTO pacientes (nombre, telefono, email) VALUES ('$nombre', '$telefono', '$email')";

    if (mysqli_query($conexion, $sql)) {
        echo "<div class='alert alert-success mt-3 container'>Paciente guardado con éxito.</div>";
    } else {
        echo "Error: " . mysqli_error($conexion);
    }
}
?>

<div class="container mt-4">
    <div class="row">
        <div class="col-md-4">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Nuevo Paciente</h5>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Nombre Completo</label>
                            <input type="text" name="nombre" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Teléfono</label>
                            <input type="text" name="telefono" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control">
                        </div>
                        <button type="submit" name="guardar_paciente" class="btn btn-primary w-100">Guardar
                            Paciente</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0">Lista de Pacientes</h5>
                </div>
                <div class="card-body p-0">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nombre</th>
                                <th>Teléfono</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $query = "SELECT * FROM pacientes ORDER BY id DESC";
                            $resultado = mysqli_query($conexion, $query);
                            while ($row = mysqli_fetch_array($resultado)) { ?>
                                <tr>
                                    <td><?php echo $row['id']; ?></td>
                                    <td><?php echo $row['nombre']; ?></td>
                                    <td><?php echo $row['telefono']; ?></td>
                                    <td>
                                        <a href="#" class="btn btn-sm btn-info text-white"><i class="fas fa-edit"></i></a>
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