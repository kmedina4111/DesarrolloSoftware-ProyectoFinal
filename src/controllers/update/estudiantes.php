<?php
/* Controlador: POST del formulario "Editar estudiante" → guarda los cambios y vuelve a la página */
require_once __DIR__ . '/../../config.php/auth.php';
require_once __DIR__ . '/../../connection/connection.php';
require_once __DIR__ . '/../validate/estudiantes.php';
require_once __DIR__ . '/../../models/list/estudiantes.php';
require_once __DIR__ . '/../../models/update/estudiantes.php';

exigir_login();
const PAGINA_ESTUDIANTES = BASE . '/src/pages/clientes.php';
exigir_post(PAGINA_ESTUDIANTES);

$id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if (!$id || !estudiantes_buscar(db(), $id)) {
    flash('error', 'El estudiante ya no existe.');
    volver(PAGINA_ESTUDIANTES);
}

[$datos, $error] = estudiantes_validar($_POST);
if ($error) {
    flash('error', $error, ['id' => $id] + $datos);
    volver(PAGINA_ESTUDIANTES);
}

try {
    estudiantes_actualizar(db(), $id, $datos);
    flash('ok', "Se guardaron los cambios de {$datos['nombre']}.");
} catch (PDOException $e) {
    $msg = estudiantes_duplicado($e);
    if (!$msg) throw $e;
    flash('error', $msg, ['id' => $id] + $datos);
}
volver(PAGINA_ESTUDIANTES);
