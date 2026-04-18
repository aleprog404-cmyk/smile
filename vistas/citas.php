//Seccion que permite agendar citas

// Incluimos la conexión a la base de datos, el encabezado y la barra de navegación.
<?php
include '../config/db.php';
include '../includes/header.php';
include '../includes/navbar.php';

// Lógica para guardar la cita en la base de datos
if (isset($_POST['guardar_cita'])) {
    $paciente_id = $_POST['paciente_id'];
    $fecha = $_POST['fecha_cita'];
    $motivo = $_POST['motivo'];

    $sql = "INSERT INTO citas (paciente_id, fecha_cita, motivo) VALUES ('$paciente_id', '$fecha', '$motivo')";

    if (mysqli_query($conexion, $sql)) {
        echo "<div class='alert alert-success mt-3 container'>Cita agendada correctamente.</div>";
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
                    <h5 class="mb-0">Agendar Nueva Cita</h5>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Seleccionar Paciente</label>
                            <select name="paciente_id" class="form-select" required>
                                <option value="">Seleccione...</option>
                                <?php
                                $res_p = mysqli_query($conexion, "SELECT id, nombre FROM pacientes");
                                while ($p = mysqli_fetch_array($res_p)) {
                                    echo "<option value='" . $p['id'] . "'>" . $p['nombre'] . "</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Fecha y Hora</label>
                            <input type="datetime-local" name="fecha_cita" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Motivo / Tratamiento</label>
                            <textarea name="motivo" class="form-control" rows="3"></textarea>
                        </div>
                        <button type="submit" name="guardar_cita" class="btn btn-primary w-100">Agendar Cita</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0">Agenda de Citas</h5>
                </div>
                <div class="card-body p-0">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Paciente</th>
                                <th>Fecha/Hora</th>
                                <th>Motivo</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            // Usamos JOIN para traer el nombre del paciente en lugar de solo el ID
                            $query = "SELECT c.fecha_cita, c.motivo, p.nombre 
                                      FROM citas c 
                                      JOIN pacientes p ON c.paciente_id = p.id 
                                      ORDER BY c.fecha_cita ASC";
                            $resultado = mysqli_query($conexion, $query);
                            while ($row = mysqli_fetch_array($resultado)) { ?>
                                <tr>
                                    <td><strong><?php echo $row['nombre']; ?></strong></td>
                                    <td><?php echo date('d/m/Y H:i', strtotime($row['fecha_cita'])); ?></td>
                                    <td><?php echo $row['motivo']; ?></td>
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
include '../includes/footer.php';
?>