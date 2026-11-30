<?php
/* Controlador: POST del diálogo "¿Desactivar curso?" → desactiva (activo = 0) o elimina si no tiene historial. */
require_once __DIR__ . '/../../config.php/auth.php';
require_once __DIR__ . '/../../connection/connection.php';
require_once __DIR__ . '/../../models/list/cursos.php';
require_once __DIR__ . '/../../models/delete/cursos.php';

exigir_login();
const PAGINA_CURSOS = BASE . '/src/pages/cursos.php';
exigir_post(PAGINA_CURSOS);

$db = db();
$id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$accion = is_string($_POST['accion'] ?? null) ? $_POST['accion'] : '';
$curso = $id ? cursos_buscar($db, $id) : null;

if (!$curso) {
    flash('error', 'El curso ya no existe.');
    volver(PAGINA_CURSOS);
}

if ($accion === 'desactivar') {
    if (!(bool) $curso['activo']) {
        flash('error', "El curso {$curso['nombre']} ya estaba inactivo.");
    } else {
        cursos_desactivar($db, $id);
        flash('ok', "Se desactivó el curso {$curso['nombre']}.");
    }
    volver(PAGINA_CURSOS);
}

if ($accion === 'eliminar') {
    try {
        cursos_eliminar($db, $id);
        flash('ok', "Se eliminó el curso {$curso['nombre']}.");
    } catch (PDOException $e) {
        if (($e->errorInfo[1] ?? null) !== 1451) throw $e;
        flash('error', "{$curso['nombre']} tiene matrículas, pagos o certificados registrados: no se puede eliminar, solo desactivar.");
    }
    volver(PAGINA_CURSOS);
}

flash('error', 'Acción no válida.');
volver(PAGINA_CURSOS);
