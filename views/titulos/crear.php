<?php

require_once __DIR__ . '/../../models/Titulo.php';

$titulo = new Titulo();

$publicadores = $titulo->obtenerPublicadores();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $datos = [
        'id_titulo' => trim($_POST['id_titulo']),
        'titulo' => trim($_POST['titulo']),
        'tipo' => trim($_POST['tipo']),
        'id_pub' => trim($_POST['id_pub']),
        'precio' => $_POST['precio'] !== '' ? $_POST['precio'] : null,
        'avance' => $_POST['avance'] !== '' ? $_POST['avance'] : null,
        'total_ventas' => $_POST['total_ventas'] !== '' ? $_POST['total_ventas'] : null,
        'notas' => trim($_POST['notas']),
        'fecha_pub' => $_POST['fecha_pub'],
        'contrato' => $_POST['contrato']
    ];

    if ($titulo->crear($datos)) {
        header("Location: index.php");
        exit;
    } else {
        $mensaje = "No se pudo registrar el título.";
    }
}

require_once __DIR__ . '/../../includes/header.php';

?>

<div class="row mb-3">
    <div class="col-12">
        <h3>Registrar nuevo título</h3>
        <p class="text-muted">Completa la información del título que deseas registrar.</p>
    </div>
</div>

<div class="card">

    <div class="card-header">
        <h3 class="card-title">Información del título</h3>
    </div>

    <div class="card-body">

        <?php if (isset($mensaje)): ?>
            <div class="alert alert-danger">
                <?= htmlspecialchars($mensaje) ?>
            </div>
        <?php endif; ?>

        <form method="POST">

            <div class="row">

                <div class="col-md-4 mb-3">
                    <label class="form-label">ID del título</label>
                    <input type="text" name="id_titulo" class="form-control"
                           maxlength="6" required>
                </div>

                <div class="col-md-8 mb-3">
                    <label class="form-label">Título</label>
                    <input type="text" name="titulo" class="form-control"
                           maxlength="60" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Tipo</label>
                    <input type="text" name="tipo" class="form-control"
                           maxlength="15">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Publicador</label>
                    <select name="id_pub" class="form-select" required>
                        <option value="">Selecciona un publicador</option>

                        <?php foreach ($publicadores as $publicador): ?>
                            <option value="<?= htmlspecialchars($publicador['id_pub']) ?>">
                                <?= htmlspecialchars($publicador['nombre_pub']) ?>
                            </option>
                        <?php endforeach; ?>

                    </select>
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Precio</label>
                    <input type="number" name="precio" class="form-control"
                           step="0.01" min="0">
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Avance</label>
                    <input type="number" name="avance" class="form-control"
                           step="0.01" min="0">
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Total de ventas</label>
                    <input type="number" name="total_ventas" class="form-control"
                           min="0">
                </div>

                <div class="col-md-12 mb-3">
                    <label class="form-label">Notas</label>
                    <textarea name="notas" class="form-control" rows="3"
                              maxlength="255"></textarea>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Fecha de publicación</label>
                    <input type="date" name="fecha_pub" class="form-control">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Contrato</label>
                    <select name="contrato" class="form-select" required>
                        <option value="">Selecciona una opción</option>
                        <option value="1">Sí</option>
                        <option value="0">No</option>
                    </select>
                </div>

            </div>

            <div class="d-flex gap-2">

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i>
                    Guardar título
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
