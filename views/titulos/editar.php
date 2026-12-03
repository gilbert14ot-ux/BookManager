<?php

require_once __DIR__ . '/../../models/Titulo.php';

$titulo = new Titulo();

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];

$datosTitulo = $titulo->obtenerUna($id);

if (!$datosTitulo) {
    header("Location: index.php");
    exit;
}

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

    if ($titulo->actualizar($id, $datos)) {
        header("Location: index.php");
        exit;
    } else {
        $mensaje = "No se pudieron actualizar los datos del título.";
    }

    $datosTitulo = array_merge($datosTitulo, $datos);
}

require_once __DIR__ . '/../../includes/header.php';

?>

<div class="row mb-3">
    <div class="col-12">
        <h3>Editar título</h3>
        <p class="text-muted">Modifica la información del título seleccionado.</p>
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
                           maxlength="6" required
                           value="<?= htmlspecialchars($datosTitulo['id_titulo']) ?>">
                </div>

                <div class="col-md-8 mb-3">
                    <label class="form-label">Título</label>
                    <input type="text" name="titulo" class="form-control"
                           maxlength="60" required
                           value="<?= htmlspecialchars($datosTitulo['titulo']) ?>">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Tipo</label>
                    <input type="text" name="tipo" class="form-control"
                           maxlength="15"
                           value="<?= htmlspecialchars($datosTitulo['tipo'] ?? '') ?>">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Publicador</label>
                    <select name="id_pub" class="form-select" required>

                        <option value="">Selecciona un publicador</option>

                        <?php foreach ($publicadores as $publicador): ?>

                            <option value="<?= htmlspecialchars($publicador['id_pub']) ?>"
                                <?= $datosTitulo['id_pub'] == $publicador['id_pub'] ? 'selected' : '' ?>>

                                <?= htmlspecialchars($publicador['nombre_pub']) ?>

                            </option>

                        <?php endforeach; ?>

                    </select>
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Precio</label>
                    <input type="number" name="precio" class="form-control"
                           step="0.01" min="0"
                           value="<?= htmlspecialchars((string) ($datosTitulo['precio'] ?? '')) ?>">
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Avance</label>
                    <input type="number" name="avance" class="form-control"
                           step="0.01" min="0"
                           value="<?= htmlspecialchars((string) ($datosTitulo['avance'] ?? '')) ?>">
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Total de ventas</label>
                    <input type="number" name="total_ventas" class="form-control"
                           min="0"
                           value="<?= htmlspecialchars((string) ($datosTitulo['total_ventas'] ?? '')) ?>">
                </div>

                <div class="col-md-12 mb-3">
                    <label class="form-label">Notas</label>
                    <textarea name="notas" class="form-control" rows="3"
                              maxlength="255"><?= htmlspecialchars($datosTitulo['notas'] ?? '') ?></textarea>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Fecha de publicación</label>
                    <input type="date" name="fecha_pub" class="form-control"
                           value="<?= !empty($datosTitulo['fecha_pub']) ? date('Y-m-d', strtotime($datosTitulo['fecha_pub'])) : '' ?>">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Contrato</label>
                    <select name="contrato" class="form-select" required>

                        <option value="1"
                            <?= $datosTitulo['contrato'] == '1' ? 'selected' : '' ?>>
                            Sí
                        </option>

                        <option value="0"
                            <?= $datosTitulo['contrato'] == '0' ? 'selected' : '' ?>>
                            No
                        </option>

                    </select>
                </div>

            </div>

            <div class="d-flex gap-2">

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i>
                    Actualizar título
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
