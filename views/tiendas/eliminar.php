<?php

require_once __DIR__ . '/../../models/Tienda.php';

$tienda = new Tienda();

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];

$datosTienda = $tienda->obtenerUna($id);

if (!$datosTienda) {
    header("Location: index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if ($tienda->eliminar($id)) {
        header("Location: index.php");
        exit;
    } else {
        $mensaje = "No se pudo eliminar la tienda.";
    }
}

require_once __DIR__ . '/../../includes/header.php';

?>

<div class="row mb-3">
    <div class="col-12">
        <h3>Eliminar tienda</h3>
        <p class="text-muted">Confirma si deseas eliminar este registro.</p>
    </div>
</div>

<div class="card border-danger">

    <div class="card-header bg-danger text-white">
        <h3 class="card-title">
            <i class="bi bi-exclamation-triangle me-1"></i>
            Confirmación de eliminación
        </h3>
    </div>

    <div class="card-body">

        <?php if (isset($mensaje)): ?>
            <div class="alert alert-danger">
                <?= htmlspecialchars($mensaje) ?>
            </div>
        <?php endif; ?>

        <p>
            ¿Estás seguro de que deseas eliminar la siguiente tienda?
        </p>

        <table class="table table-bordered">

            <tr>
                <th style="width: 200px;">ID</th>
                <td><?= htmlspecialchars($datosTienda['id_tienda']) ?></td>
            </tr>

            <tr>
                <th>Nombre</th>
                <td><?= htmlspecialchars($datosTienda['nombre_tienda']) ?></td>
            </tr>

            <tr>
                <th>Ciudad</th>
                <td><?= htmlspecialchars($datosTienda['ciudad']) ?></td>
            </tr>

            <tr>
                <th>País</th>
                <td><?= htmlspecialchars($datosTienda['pais'] ?? '') ?></td>
            </tr>

        </table>

        <div class="alert alert-warning">
            <i class="bi bi-exclamation-circle me-1"></i>
            Esta acción no se puede deshacer.
        </div>

        <form method="POST">

            <button type="submit" class="btn btn-danger">
                <i class="bi bi-trash me-1"></i>
                Sí, eliminar tienda
            </button>

            <a href="index.php" class="btn btn-secondary">
                <i class="bi bi-x-circle me-1"></i>
                Cancelar
            </a>

        </form>

    </div>

</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
