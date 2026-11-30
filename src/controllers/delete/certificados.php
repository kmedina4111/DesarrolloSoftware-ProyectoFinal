<?php
/* Controlador: POST del diálogo "¿Anular certificado?" → pasa el estado a "anulado" (no se borra). */
require_once __DIR__ . '/../../config.php/auth.php';
require_once __DIR__ . '/../../connection/connection.php';
require_once __DIR__ . '/../../models/list/certificados.php';
require_once __DIR__ . '/../../models/delete/certificados.php';

exigir_login();
const PAGINA_CERTIFICADOS = BASE . '/src/pages/certificados.php';
exigir_post(PAGINA_CERTIFICADOS);

$db = db();
$id = (int) filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'default' => 0]]);
$cert = $id ? certificados_buscar($db, $id) : null;

if (!$cert) {
    flash('error', 'El certificado ya no existe.');
} elseif ($cert['estado'] === 'anulado') {
    flash('error', "El certificado {$cert['codigo']} ya estaba anulado.");
} else {
    certificados_anular($db, $id);
    flash('ok', "Se anuló el certificado {$cert['codigo']} de {$cert['estudiante']}.");
}
volver(PAGINA_CERTIFICADOS);
