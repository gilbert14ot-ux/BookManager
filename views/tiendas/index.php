<?php

require_once __DIR__ . '/../../models/Tienda.php';

$tienda = new Tienda();
$tiendas = $tienda->obtenerTodas();

require_once __DIR__ . '/../../includes/header.php';

?>

<div class="row mb-3">
    <div class="col-sm-6">
        <h3>Gestión de Tiendas</h3>
        <p class="text-muted">Administra las tiendas registradas en el sistema.</p>
    </div>

    <div class="col-sm-6 text-sm-end">
        <a href="crear.php" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i>
            Nueva tienda
        </a>
    </div>
</div>

<div class="card">

    <div class="card-header">
        <h3 class="card-title">Listado de tiendas</h3>
    </div>

    <div class="card-body table-responsive">

        <table class="table table-bordered table-striped table-hover align-middle">

            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Dirección</th>
                    <th>Ciudad</th>
                    <th>Estado</th>
                    <th>País</th>
                    <th>Código Postal</th>
                    <th>Términos</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($tiendas as $fila): ?>

                    <tr>
                        <td><?= htmlspecialchars($fila['id_tienda']) ?></td>
                        <td><?= htmlspecialchars($fila['nombre_tienda']) ?></td>
                        <td><?= htmlspecialchars($fila['direcc_tienda']) ?></td>
                        <td><?= htmlspecialchars($fila['ciudad']) ?></td>
                        <td><?= htmlspecialchars($fila['estado']) ?></td>
                        <td><?= htmlspecialchars($fila['pais']) ?></td>
                        <td><?= htmlspecialchars($fila['cod_postal']) ?></td>
                        <td><?= htmlspecialchars($fila['terminos']) ?></td>

                        <td class="text-nowrap">

                            <a href="editar.php?id=<?= urlencode($fila['id_tienda']) ?>"
                               class="btn btn-warning btn-sm"
                               title="Editar">
                                <i class="bi bi-pencil"></i>
                            </a>

                            <a href="eliminar.php?id=<?= urlencode($fila['id_tienda']) ?>"
                               class="btn btn-danger btn-sm"
                               title="Eliminar">
                                <i class="bi bi-trash"></i>
                            </a>

                        </td>
                    </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

    </div>

    <div class="card-footer text-muted">
        Total de tiendas: <?= count($tiendas) ?>
    </div>

</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
