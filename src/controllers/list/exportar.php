<?php
/* Controlador: descarga el listado completo de un módulo en formato CSV UTF-8 con BOM (compatible con Excel). */
require_once __DIR__ . '/../../config.php/auth.php';
require_once __DIR__ . '/reporte_datos.php';

exigir_login();

$modulo = is_string($_GET['modulo'] ?? null) ? trim($_GET['modulo']) : '';
$datos = reporte_obtener_datos($modulo, $_GET);

if (!$datos) {
    http_response_code(400);
    exit('Módulo de exportación no válido.');
}

// Evita inyección de fórmulas al abrir el CSV en Excel
$seguro = static function (string $celda): string {
    return preg_match('/^[=+\-@\t\r]/', $celda) ? "'" . $celda : $celda;
};

$nombre_archivo = $datos['archivo'] . '-' . date('Y-m-d') . '.csv';
header('Content-Type: text/csv; charset=UTF-8');
header('Content-Disposition: attachment; filename="' . $nombre_archivo . '"');
header('X-Content-Type-Options: nosniff');

$out = fopen('php://output', 'wb');
fwrite($out, "\xEF\xBB\xBF");
fputcsv($out, $datos['columnas'], ';');
foreach ($datos['filas'] as $fila) {
    fputcsv($out, array_map($seguro, $fila), ';');
}
fclose($out);
exit;
