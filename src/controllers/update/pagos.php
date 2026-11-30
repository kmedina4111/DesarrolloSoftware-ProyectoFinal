<?php
/* Controlador: POST del formulario lateral en modo "editar" o "validar" (campo accion).
   - editar: guarda los cambios de un pago pendiente o validado.
   - validar: guarda los datos revisados, marca el pago como validado y matricula al estudiante en el curso. */
require_once __DIR__ . '/../../config.php/auth.php';
require_once __DIR__ . '/../../connection/connection.php';
require_once __DIR__ . '/../../models/list/estudiantes.php';
require_once __DIR__ . '/../../models/list/cursos.php';
require_once __DIR__ . '/../../models/list/pagos.php';
require_once __DIR__ . '/../validate/pagos.php';
require_once __DIR__ . '/../../models/update/pagos.php';

exigir_login();
const PAGINA_PAGOS = BASE . '/src/pages/pagos.php';
exigir_post(PAGINA_PAGOS);

$db = db();
$accion = ($_POST['accion'] ?? '') === 'validar' ? 'validar' : 'editar';
$id = (int) filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'default' => 0]]);
$pago = $id ? pagos_buscar($db, $id) : null;

$bloqueo = match (true) {
    !$pago                                                 => 'El pago ya no existe.',
    $pago['estado'] === 'anulado'                          => "El pago {$pago['ref']} está anulado y no se puede modificar.",
    $accion === 'validar' && $pago['estado'] !== 'pendiente' => "El pago {$pago['ref']} ya estaba validado.",
    default => null,
};
if ($bloqueo) {
    flash('error', $bloqueo);
    volver(PAGINA_PAGOS);
}

[$datos, $error] = pagos_validar_datos($db, $_POST, $pago);
if (!$error) [$datos['comprobante'], $error] = pagos_comprobante_subir($_FILES['comprobante'] ?? null);
if ($error) {
    flash('error', $error, pagos_old($datos, ['id' => $id, 'accion' => $accion, 'ref' => $pago['ref']]));
    volver(PAGINA_PAGOS);
}

try {
    $accion === 'validar' ? pagos_validar($db, $id, $datos) : pagos_actualizar($db, $id, $datos);
} catch (Throwable $e) {
    pagos_comprobante_borrar($datos['comprobante']);
    throw $e;
}
// Si se adjuntó un comprobante nuevo, el anterior ya no lo referencia nadie
if ($datos['comprobante']) pagos_comprobante_borrar($pago['comprobante']);

flash('ok', $accion === 'validar'
    ? "Se validó el pago {$pago['ref']}: el estudiante quedó matriculado en el curso."
    : "Se guardaron los cambios del pago {$pago['ref']}.");
volver(PAGINA_PAGOS);
