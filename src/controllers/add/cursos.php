<?php
/* Controlador: POST del formulario "Nuevo curso" → crea el registro y vuelve a la página */
require_once __DIR__ . '/../../config.php/auth.php';
require_once __DIR__ . '/../../connection/connection.php';
require_once __DIR__ . '/../validate/cursos.php';
require_once __DIR__ . '/../../models/add/cursos.php';

exigir_login();
const PAGINA_CURSOS = BASE . '/src/pages/cursos.php';
exigir_post(PAGINA_CURSOS);

[$datos, $error] = cursos_validar($_POST);
if ($error) {
    flash('error', $error, $datos);
    volver(PAGINA_CURSOS);
}

try {
    cursos_crear(db(), $datos);
    flash('ok', "Se creó el curso {$datos['nombre']}.");
} catch (PDOException $e) {
    $msg = cursos_duplicado($e);
    if (!$msg) throw $e;
    flash('error', $msg, $datos);
}
volver(PAGINA_CURSOS);
