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

    $datos = [
        'id_tienda' => trim($_POST['id_tienda']),
        'nombre_tienda' => trim($_POST['nombre_tienda']),
        'direcc_tienda' => trim($_POST['direcc_tienda']),
        'ciudad' => trim($_POST['ciudad']),
        'estado' => trim($_POST['estado']),
        'pais' => trim($_POST['pais']),
        'cod_postal' => trim($_POST['cod_postal']),
        'terminos' => trim($_POST['terminos'])
    ];

    if ($tienda->actualizar($id, $datos)) {
        header("Location: index.php");
        exit;
    } else {
        $mensaje = "No se pudieron actualizar los datos de la tienda.";
    }

    $datosTienda = array_merge($datosTienda, $datos);
}

require_once __DIR__ . '/../../includes/header.php';

?>

<div class="row mb-3">
    <div class="col-12">
        <h3>Editar tienda</h3>
        <p class="text-muted">Modifica la información de la tienda seleccionada.</p>
    </div>
</div>

<div class="card">

    <div class="card-header">
        <h3 class="card-title">Información de la tienda</h3>
    </div>

    <div class="card-body">

        <?php if (isset($mensaje)): ?>
            <div class="alert alert-danger">
                <?= htmlspecialchars($mensaje) ?>
            </div>
        <?php endif; ?>

        <form method="POST">

            <div class="row">

                <div class="col-md-6 mb-3">
                    <label class="form-label">ID de tienda</label>
                    <input type="text" name="id_tienda" class="form-control"
                           maxlength="4" required
                           value="<?= htmlspecialchars($datosTienda['id_tienda']) ?>">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Nombre de la tienda</label>
                    <input type="text" name="nombre_tienda" class="form-control"
                           maxlength="40" required
                           value="<?= htmlspecialchars($datosTienda['nombre_tienda']) ?>">
                </div>

                <div class="col-md-12 mb-3">
                    <label class="form-label">Dirección</label>
                    <input type="text" name="direcc_tienda" class="form-control"
                           maxlength="40" required
                           value="<?= htmlspecialchars($datosTienda['direcc_tienda']) ?>">
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Ciudad</label>
                    <input type="text" name="ciudad" class="form-control"
                           maxlength="15" required
                           value="<?= htmlspecialchars($datosTienda['ciudad']) ?>">
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Estado</label>
                    <input type="text" name="estado" class="form-control"
                           maxlength="2"
                           value="<?= htmlspecialchars($datosTienda['estado'] ?? '') ?>">
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">País</label>
                    <input type="text" name="pais" class="form-control"
                           maxlength="3"
                           value="<?= htmlspecialchars($datosTienda['pais'] ?? '') ?>">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Código postal</label>
                    <input type="text" name="cod_postal" class="form-control"
                           maxlength="5"
                           value="<?= htmlspecialchars($datosTienda['cod_postal'] ?? '') ?>">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Términos</label>
                    <input type="text" name="terminos" class="form-control"
                           maxlength="6"
                           value="<?= htmlspecialchars($datosTienda['terminos'] ?? '') ?>">
                </div>

            </div>

            <div class="d-flex gap-2">

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i>
                    Actualizar tienda
                </button>

                <a href="index.php" class="btn btn-secondary">
                    <i class="bi bi-arrow-left me-1"></i>
                    Volver
                </a>

            </div>

        </form>

    </div>

</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
