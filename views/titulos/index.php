<?php

require_once __DIR__ . '/../../models/Titulo.php';

$titulo = new Titulo();
$titulos = $titulo->obtenerTodos();

require_once __DIR__ . '/../../includes/header.php';

?>

<div class="row mb-3">

    <div class="col-sm-6">
        <h3>Gestión de Títulos</h3>
        <p class="text-muted">
            Administra los títulos registrados en la librería.
        </p>
    </div>

    <div class="col-sm-6 text-sm-end">
        <a href="crear.php" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i>
            Nuevo título
        </a>
    </div>

</div>

<div class="card">

    <div class="card-header">
        <h3 class="card-title">Listado de títulos</h3>
    </div>

    <div class="card-body table-responsive">

        <table class="table table-bordered table-striped table-hover align-middle">

            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Título</th>
                    <th>Tipo</th>
                    <th>Publicador</th>
                    <th>Precio</th>
                    <th>Ventas</th>
                    <th>Fecha de publicación</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($titulos as $fila): ?>

                    <tr>

                        <td>
                            <?= htmlspecialchars($fila['id_titulo']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($fila['titulo']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($fila['tipo'] ?? '') ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($fila['nombre_pub'] ?? 'Sin publicador') ?>
                        </td>

                        <td>
                            <?= $fila['precio'] !== null
                                ? '$' . number_format((float) $fila['precio'], 2)
                                : 'No disponible' ?>
                        </td>

                        <td>
                            <?= htmlspecialchars((string) ($fila['total_ventas'] ?? 0)) ?>
                        </td>

                        <td>
                            <?= !empty($fila['fecha_pub'])
                                ? date('d/m/Y', strtotime($fila['fecha_pub']))
                                : 'No disponible' ?>
                        </td>

                        <td class="text-nowrap">

                            <a href="editar.php?id=<?= urlencode($fila['id_titulo']) ?>"
                               class="btn btn-warning btn-sm"
                               title="Editar">
                                <i class="bi bi-pencil"></i>
                            </a>

                            <a href="eliminar.php?id=<?= urlencode($fila['id_titulo']) ?>"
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
        Total de títulos: <?= count($titulos) ?>
    </div>

</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
