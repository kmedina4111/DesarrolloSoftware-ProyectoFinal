<?php
/* Controlador: POST del formulario "Editar curso" → guarda los cambios y vuelve a la página */
require_once __DIR__ . '/../../config.php/auth.php';
require_once __DIR__ . '/../../connection/connection.php';
require_once __DIR__ . '/../validate/cursos.php';
require_once __DIR__ . '/../../models/list/cursos.php';
require_once __DIR__ . '/../../models/update/cursos.php';

exigir_login();
const PAGINA_CURSOS = BASE . '/src/pages/cursos.php';
exigir_post(PAGINA_CURSOS);

$db = db();
$id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if (!$id || !cursos_buscar($db, $id)) {
    flash('error', 'El curso ya no existe.');
    volver(PAGINA_CURSOS);
}

$inscritos = cursos_inscritos($db, $id);
[$datos, $error] = cursos_validar($_POST, $inscritos);
if ($error) {
    flash('error', $error, ['id' => $id] + $datos);
    volver(PAGINA_CURSOS);
}

try {
    cursos_actualizar($db, $id, $datos);
    flash('ok', "Se guardaron los cambios de {$datos['nombre']}.");
} catch (PDOException $e) {
    $msg = cursos_duplicado($e);
    if (!$msg) throw $e;
    flash('error', $msg, ['id' => $id] + $datos);
}
volver(PAGINA_CURSOS);
