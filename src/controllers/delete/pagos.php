<?php
/* Controlador: POST del diálogo "¿Anular pago?" → marca el pago como anulado (no se borra: es un registro contable).
   La matrícula que haya generado al validarse se conserva; si corresponde quitarla, se hace desde cursos/estudiantes. */
require_once __DIR__ . '/../../config.php/auth.php';
require_once __DIR__ . '/../../connection/connection.php';
require_once __DIR__ . '/../../models/list/pagos.php';
require_once __DIR__ . '/../../models/delete/pagos.php';

exigir_login();
const PAGINA_PAGOS = BASE . '/src/pages/pagos.php';
exigir_post(PAGINA_PAGOS);

$db = db();
$id = (int) filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'default' => 0]]);
$pago = $id ? pagos_buscar($db, $id) : null;

if (!$pago) {
    flash('error', 'El pago ya no existe.');
} elseif ($pago['estado'] === 'anulado') {
    flash('error', "El pago {$pago['ref']} ya estaba anulado.");
} else {
    pagos_anular($db, $id);
    flash('ok', "Se anuló el pago {$pago['ref']} de {$pago['estudiante']}.");
}
volver(PAGINA_PAGOS);
