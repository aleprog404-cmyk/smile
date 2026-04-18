<?php
// Incluimos la conexión a la base de datos, el encabezado y la barra de navegación.
include 'config/db.php';
include 'includes/header.php';
include 'includes/navbar.php';
?>

<div class="container">
    <div class="row">
        <div class="col-12">
            <h1 class="text-center mt-5">Bienvenido a SMILE</h1>
            <p class="text-center text-muted">Panel de control del consultorio dental</p>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-md-6 mb-4">
            <div class="card shadow">
                <div class="card-body">
                    <h5 class="card-title"><i class="fas fa-calendar-alt text-primary"></i> Próximas Citas</h5>
                    <p class="card-text">Gestiona los horarios y citas de tus pacientes.</p>
                    <a href="#" class="btn btn-primary">Ver Citas</a>
                </div>
            </div>
        </div>
        <div class="col-md-6 mb-4">
            <div class="card shadow">
                <div class="card-body">
                    <h5 class="card-title"><i class="fas fa-boxes text-success"></i> Inventario Depósito</h5>
                    <p class="card-text">Controla el stock de productos y materiales.</p>
                    <a href="#" class="btn btn-success">Ver Productos</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
// Incluimos el pie de página
include 'includes/footer.php';
?>