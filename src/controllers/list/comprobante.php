<?php
/* Controlador: GET ?id=<pago> → muestra el comprobante del pago. Los archivos están en storage/ (sin acceso web directo),
   así que solo un usuario con sesión puede verlos. */
require_once __DIR__ . '/../../config.php/auth.php';
require_once __DIR__ . '/../../connection/connection.php';
require_once __DIR__ . '/../../models/list/pagos.php';
require_once __DIR__ . '/../validate/pagos.php';

exigir_login();

$id = (int) filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'default' => 0]]);
$pago = $id ? pagos_buscar(db(), $id) : null;
$nombre = $pago['comprobante'] ?? '';
$ruta = PAGOS_COMPROBANTES_DIR . '/' . $nombre;

if (!preg_match('/^comprobante-[0-9a-f]{24}\.(pdf|jpg|png)$/', $nombre, $m) || !is_file($ruta)) {
    http_response_code(404);
    exit('Comprobante no encontrado.');
}

$tipo = array_search($m[1], PAGOS_COMPROBANTE_TIPOS, true);
header('Content-Type: ' . $tipo);
header('Content-Length: ' . filesize($ruta));
header('Content-Disposition: inline; filename="' . $pago['ref'] . '.' . $m[1] . '"');
header('X-Content-Type-Options: nosniff');
header('Cache-Control: private, no-store');
readfile($ruta);
