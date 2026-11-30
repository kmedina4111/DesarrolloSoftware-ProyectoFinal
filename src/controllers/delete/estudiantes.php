<?php
/* Controlador: POST del diálogo de baja → elimina al estudiante; si tiene historial (matrículas, pagos,
   certificados) la FK lo impide y se le da de baja como "inactivo" para no perder ese historial. */
require_once __DIR__ . '/../../config.php/auth.php';
require_once __DIR__ . '/../../connection/connection.php';
require_once __DIR__ . '/../../models/list/estudiantes.php';
require_once __DIR__ . '/../../models/delete/estudiantes.php';

exigir_login();
const PAGINA_ESTUDIANTES = BASE . '/src/pages/clientes.php';
exigir_post(PAGINA_ESTUDIANTES);

$id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$est = $id ? estudiantes_buscar(db(), $id) : null;
if (!$est) {
    flash('error', 'El estudiante ya no existe.');
    volver(PAGINA_ESTUDIANTES);
}

try {
    estudiantes_eliminar(db(), $id);
    flash('ok', "Se eliminó a {$est['nombre']}.");
} catch (PDOException $e) {
    if (($e->errorInfo[1] ?? null) !== 1451) throw $e;
    estudiantes_inactivar(db(), $id);
    flash('ok', "{$est['nombre']} tiene pagos o matrículas registrados: se le dio de baja (inactivo) en lugar de eliminarlo.");
}
volver(PAGINA_ESTUDIANTES);
