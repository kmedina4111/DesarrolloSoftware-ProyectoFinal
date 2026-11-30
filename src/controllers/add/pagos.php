<?php
/* Controlador: POST del formulario "Registrar pago" → crea el pago como "pendiente" y vuelve a la página */
require_once __DIR__ . '/../../config.php/auth.php';
require_once __DIR__ . '/../../connection/connection.php';
require_once __DIR__ . '/../../models/list/estudiantes.php';
require_once __DIR__ . '/../../models/list/cursos.php';
require_once __DIR__ . '/../validate/pagos.php';
require_once __DIR__ . '/../../models/add/pagos.php';

exigir_login();
const PAGINA_PAGOS = BASE . '/src/pages/pagos.php';
exigir_post(PAGINA_PAGOS);

$db = db();
[$datos, $error] = pagos_validar_datos($db, $_POST);
if (!$error) [$datos['comprobante'], $error] = pagos_comprobante_subir($_FILES['comprobante'] ?? null);
if ($error) {
    flash('error', $error, pagos_old($datos));
    volver(PAGINA_PAGOS);
}

try {
    [, $ref] = pagos_crear($db, $datos);
} catch (Throwable $e) {
    pagos_comprobante_borrar($datos['comprobante']); // no dejar archivos huérfanos
    throw $e;
}
flash('ok', "Se registró el pago $ref por S/ " . number_format((float) $datos['monto'], 2) . '. Queda pendiente de validación.');
volver(PAGINA_PAGOS);
