<?php
/* Vista imprimible / Guardar PDF del listado completo de cualquier módulo (A4 horizontal). */
require_once __DIR__ . '/../config.php/auth.php';
require_once __DIR__ . '/../controllers/list/reporte_datos.php';

exigir_login();

$modulo = is_string($_GET['modulo'] ?? null) ? trim($_GET['modulo']) : '';
$datos = reporte_obtener_datos($modulo, $_GET);

if (!$datos) {
    http_response_code(404);
    ?>
<!doctype html>
<html lang="es">
<?php $title = 'Reporte no encontrado'; $styles = ['reporte']; include __DIR__ . '/../modules/head.php'; ?>
<body class="report-page">
    <main class="report-empty">
        <h1>Reporte no encontrado</h1>
        <p>El módulo solicitado no es válido.</p>
        <a class="report-btn" href="<?= url('/src/pages/overview.php') ?>">Volver al panel</a>
    </main>
</body>
</html>
<?php
    exit;
}

$total_filas = count($datos['filas']);
$generado = date('d/m/Y H:i');
?>
<!doctype html>
<html lang="es">
<?php $title = $datos['titulo']; $styles = ['reporte']; include __DIR__ . '/../modules/head.php'; ?>
<body class="report-page">
    <header class="print-bar">
        <a class="report-btn" href="<?= htmlspecialchars($datos['volver']) ?>">
            <i class="fi fi-rr-arrow-left" aria-hidden="true"></i> Volver
        </a>
        <span class="print-bar-meta"><?= htmlspecialchars($datos['titulo']) ?> · <?= $total_filas ?> registro(s)</span>
        <button id="btn-imprimir" type="button" class="report-btn report-btn-dark">
            <i class="fi fi-rr-print" aria-hidden="true"></i> Imprimir / Guardar PDF
        </button>
    </header>

    <main class="report-sheet">
        <div class="report-head">
            <div class="brand">
                <span class="logo" aria-hidden="true"><i></i><i></i><i></i></span>
                <span class="brand-name">Sendero Digital</span>
            </div>
            <div class="report-title-block">
                <h1><?= htmlspecialchars($datos['titulo']) ?></h1>
                <p>Generado el <?= htmlspecialchars($generado) ?> · Total: <strong><?= $total_filas ?></strong></p>
            </div>
        </div>

        <?php if ($datos['filas']): ?>
            <table class="report-table">
                <thead>
                    <tr>
                        <?php foreach ($datos['columnas'] as $col): ?>
                            <th><?= htmlspecialchars($col) ?></th>
                        <?php endforeach; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($datos['filas'] as $fila): ?>
                        <tr>
                            <?php foreach ($fila as $celda): ?>
                                <td><?= htmlspecialchars($celda) ?></td>
                            <?php endforeach; ?>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p class="report-no-rows">No hay registros para mostrar en este reporte.</p>
        <?php endif; ?>
    </main>

    <script src="<?= url('/assets/js/reporte.js') ?>"></script>
</body>
</html>
