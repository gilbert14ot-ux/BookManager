<?php

require_once "models/Tienda.php";
require_once "models/Titulo.php";

$tienda = new Tienda();
$titulo = new Titulo();

$totalTiendas = count($tienda->obtenerTodas());
$totalTitulos = count($titulo->obtenerTodos());

require_once "includes/header.php";

?>

<div class="row mb-4">

    <div class="col-12">
        <h3>Panel principal</h3>
        <p class="text-muted">
            Bienvenido al sistema de gestión de librería BookManager.
        </p>
    </div>

</div>

<!-- Tarjetas de estadísticas -->

<div class="row">

    <div class="col-lg-6 col-12 mb-4">

        <div class="small-box text-bg-primary">

            <div class="inner">

                <h3><?= $totalTiendas ?></h3>

                <p>Tiendas registradas</p>

            </div>

            <div class="small-box-icon">
                <i class="bi bi-shop"></i>
            </div>

            <a href="views/tiendas/index.php" class="small-box-footer link-light link-underline-opacity-0">
                Administrar tiendas
                <i class="bi bi-arrow-right-circle ms-1"></i>
            </a>

        </div>

    </div>

    <div class="col-lg-6 col-12 mb-4">

        <div class="small-box text-bg-success">

            <div class="inner">

                <h3><?= $totalTitulos ?></h3>

                <p>Títulos registrados</p>

            </div>

            <div class="small-box-icon">
                <i class="bi bi-book"></i>
            </div>

            <a href="views/titulos/index.php" class="small-box-footer link-light link-underline-opacity-0">
                Administrar títulos
                <i class="bi bi-arrow-right-circle ms-1"></i>
            </a>

        </div>

    </div>

</div>

<!-- Información general -->

<div class="card">

    <div class="card-header">

        <h3 class="card-title">
            <i class="bi bi-info-circle me-2"></i>
            Información del sistema
        </h3>

    </div>

    <div class="card-body">

        <h5>Bienvenido a BookManager</h5>

        <p>
            BookManager es un sistema de gestión de librería
            que permite administrar las tiendas y los títulos
            registrados en la base de datos.
        </p>

        <p>
            Desde el menú lateral puedes acceder a los diferentes
            módulos y realizar operaciones de registro, consulta,
            edición y eliminación.
        </p>

        <hr>

        <div class="row">

            <div class="col-md-6 mb-3">

                <div class="d-flex align-items-center">

                    <i class="bi bi-shop fs-2 text-primary me-3"></i>

                    <div>
                        <h6 class="mb-1">Gestión de tiendas</h6>
                        <p class="text-muted mb-0">
                            Administra la información de las tiendas.
                        </p>
                    </div>

                </div>

                <a href="views/tiendas/index.php"
                   class="btn btn-outline-primary mt-3">
                    Ir a tiendas
                </a>

            </div>

            <div class="col-md-6 mb-3">

                <div class="d-flex align-items-center">

                    <i class="bi bi-book fs-2 text-success me-3"></i>

                    <div>
                        <h6 class="mb-1">Gestión de títulos</h6>
                        <p class="text-muted mb-0">
                            Administra los libros y sus publicadores.
                        </p>
                    </div>

                </div>

                <a href="views/titulos/index.php"
                   class="btn btn-outline-success mt-3">
                    Ir a títulos
                </a>

            </div>

        </div>

    </div>

</div>

<?php require_once "includes/footer.php"; ?>
