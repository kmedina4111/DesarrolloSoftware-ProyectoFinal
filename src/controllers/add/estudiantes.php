<?php
/* Controlador: POST del formulario "Nuevo estudiante" → crea el registro y vuelve a la página */
require_once __DIR__ . '/../../config.php/auth.php';
require_once __DIR__ . '/../../connection/connection.php';
require_once __DIR__ . '/../validate/estudiantes.php';
require_once __DIR__ . '/../../models/add/estudiantes.php';

exigir_login();
const PAGINA_ESTUDIANTES = BASE . '/src/pages/clientes.php';
exigir_post(PAGINA_ESTUDIANTES);

[$datos, $error] = estudiantes_validar($_POST);
if ($error) {
    flash('error', $error, $datos);
    volver(PAGINA_ESTUDIANTES);
}

try {
    estudiantes_crear(db(), $datos);
    flash('ok', "Se registró a {$datos['nombre']}.");
} catch (PDOException $e) {
    $msg = estudiantes_duplicado($e);
    if (!$msg) throw $e;
    flash('error', $msg, $datos);
}
volver(PAGINA_ESTUDIANTES);
