<?php
/* Controlador: POST del formulario "Regenerar certificado" → actualiza fecha y pasa estado a "regenerado".
   Conserva el código, estudiante y curso originales (ignora estudiante_id y curso_id que lleguen en el POST). */
require_once __DIR__ . '/../../config.php/auth.php';
require_once __DIR__ . '/../../connection/connection.php';
require_once __DIR__ . '/../../models/list/estudiantes.php';
require_once __DIR__ . '/../../models/list/cursos.php';
require_once __DIR__ . '/../../models/list/certificados.php';
require_once __DIR__ . '/../validate/certificados.php';
require_once __DIR__ . '/../../models/update/certificados.php';

exigir_login();
const PAGINA_CERTIFICADOS = BASE . '/src/pages/certificados.php';
exigir_post(PAGINA_CERTIFICADOS);

$db = db();
$id = (int) filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'default' => 0]]);
$cert = $id ? certificados_buscar($db, $id) : null;

if (!$cert) {
    flash('error', 'El certificado ya no existe.');
    volver(PAGINA_CERTIFICADOS);
}
if ($cert['estado'] === 'anulado') {
    flash('error', "El certificado {$cert['codigo']} está anulado y no se puede regenerar.");
    volver(PAGINA_CERTIFICADOS);
}

$fecha = is_string($_POST['fecha'] ?? null) ? trim($_POST['fecha']) : '';
$error = certificados_validar_fecha($fecha);
if ($error) {
    flash('error', $error, [
        'id'            => $id,
        'codigo'        => $cert['codigo'],
        'estudiante_id' => $cert['estudiante_id'],
        'curso_id'      => $cert['curso_id'],
        'fecha'         => $fecha,
        'accion'        => 'regenerar',
    ]);
    volver(PAGINA_CERTIFICADOS);
}

certificados_regenerar($db, $id, $fecha);
flash('ok', "Se regeneró el certificado {$cert['codigo']}.");
volver(PAGINA_CERTIFICADOS);
