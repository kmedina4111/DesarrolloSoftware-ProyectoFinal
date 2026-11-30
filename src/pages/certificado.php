<?php
/* Vista imprimible de un certificado individual (A4 horizontal). Requiere sesión iniciada. */
require_once __DIR__ . '/../config.php/auth.php';
require_once __DIR__ . '/../connection/connection.php';
require_once __DIR__ . '/../models/list/certificados.php';

exigir_login();

$id = (int) filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'default' => 0]]);
$cert = $id ? certificados_buscar(db(), $id) : null;

if (!$cert) {
    http_response_code(404);
    ?>
<!doctype html>
<html lang="es">
<?php $title = 'Certificado no encontrado'; $styles = ['certificado']; include __DIR__ . '/../modules/head.php'; ?>
<body class="cert-page">
    <main class="cert-not-found">
        <h1>Certificado no encontrado</h1>
        <p>El certificado solicitado no existe o el enlace es incorrecto.</p>
        <a class="cert-btn" href="<?= url('/src/pages/certificados.php') ?>">Volver a certificados</a>
    </main>
</body>
</html>
<?php
    exit;
}

$meses = [
    1 => 'enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio',
    'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre',
];
$ts = strtotime($cert['fecha']);
$fecha_larga = (int) date('j', $ts) . ' de ' . $meses[(int) date('n', $ts)] . ' de ' . date('Y', $ts);
$modalidades = ['presencial' => 'Presencial', 'virtual' => 'Virtual', 'hibrido' => 'Híbrido'];
$modalidad_texto = $modalidades[$cert['modalidad']] ?? $cert['modalidad'];
$es_anulado = $cert['estado'] === 'anulado';
?>
<!doctype html>
<html lang="es">
<?php $title = 'Certificado ' . $cert['codigo']; $styles = ['certificado']; include __DIR__ . '/../modules/head.php'; ?>
<body class="cert-page">
    <header class="print-bar">
        <a class="cert-btn" href="<?= url('/src/pages/certificados.php') ?>">
            <i class="fi fi-rr-arrow-left" aria-hidden="true"></i> Volver a certificados
        </a>
        <span class="print-bar-code"><?= htmlspecialchars($cert['codigo']) ?></span>
        <button id="btn-imprimir" type="button" class="cert-btn cert-btn-dark">
            <i class="fi fi-rr-print" aria-hidden="true"></i> Imprimir / Guardar PDF
        </button>
    </header>

    <main class="cert-stage">
        <article class="sheet <?= $es_anulado ? 'is-anulado' : '' ?>" aria-label="Certificado <?= htmlspecialchars($cert['codigo']) ?>">
            <div class="sheet-frame">
                <?php if ($es_anulado): ?>
                    <div class="anulado-banner" role="alert">ANULADO</div>
                <?php endif; ?>

                <div class="sheet-head">
                    <div class="brand">
                        <span class="logo" aria-hidden="true"><i></i><i></i><i></i></span>
                        <span class="brand-name">Sendero Digital</span>
                    </div>
                    <p class="sheet-kicker">Certificado de finalización</p>
                </div>

                <div class="sheet-body">
                    <p class="sheet-lead">Se otorga el presente certificado a</p>
                    <h1 class="sheet-student"><?= htmlspecialchars($cert['estudiante']) ?></h1>
                    <p class="sheet-dni">Documento de identidad (DNI): <strong><?= htmlspecialchars($cert['dni']) ?></strong></p>

                    <p class="sheet-lead">Por haber culminado y aprobado satisfactoriamente el curso</p>
                    <h2 class="sheet-course"><?= htmlspecialchars($cert['curso']) ?></h2>
                    <p class="sheet-meta">
                        Duración: <strong><?= (int) $cert['semanas'] ?> semanas</strong> · Modalidad: <strong><?= htmlspecialchars($modalidad_texto) ?></strong>
                    </p>
                </div>

                <footer class="sheet-foot">
                    <div class="sheet-sign">
                        <span class="sign-line" aria-hidden="true"></span>
                        <p class="sign-title">Dirección Académica</p>
                        <p class="sign-org">Sendero Digital</p>
                    </div>
                    <div class="sheet-details">
                        <p>Emitido el <strong><?= htmlspecialchars($fecha_larga) ?></strong></p>
                        <p class="sheet-code">Código de validación: <strong><?= htmlspecialchars($cert['codigo']) ?></strong></p>
                    </div>
                </footer>
            </div>
        </article>
    </main>

    <script src="<?= url('/assets/js/certificado.js') ?>"></script>
</body>
</html>
