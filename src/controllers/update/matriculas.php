<?php
/* Controlador: POST de "Marcar curso como aprobado" → actualiza matriculas.aprobado = 1 para el par estudiante-curso. */
require_once __DIR__ . '/../../config.php/auth.php';
require_once __DIR__ . '/../../connection/connection.php';
require_once __DIR__ . '/../../models/update/matriculas.php';

exigir_login();
const PAGINA_CERTIFICADOS = BASE . '/src/pages/certificados.php';
exigir_post(PAGINA_CERTIFICADOS);

$id = fn(string $k): int => (int) filter_var($_POST[$k] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'default' => 0]]);
$estudiante_id = $id('estudiante_id');
$curso_id = $id('curso_id');
$par = ['estudiante_id' => $estudiante_id, 'curso_id' => $curso_id];

if (!$estudiante_id || !$curso_id) {
    flash('error', 'Selecciona un estudiante y un curso válidos.');
    volver(PAGINA_CERTIFICADOS);
}

$db = db();
$mat = matriculas_buscar_par($db, $estudiante_id, $curso_id);
if (!$mat) {
    flash('error', 'No hay matrícula registrada para este estudiante y curso. La matrícula se crea al validar un pago.', $par);
    volver(PAGINA_CERTIFICADOS);
}

if ((bool) $mat['aprobado']) {
    flash('ok', 'El curso ya estaba marcado como aprobado.', $par);
    volver(PAGINA_CERTIFICADOS);
}

matriculas_aprobar($db, (int) $mat['id']);
flash('ok', 'Se marcó el curso como aprobado. Ya puedes emitir el certificado.', $par);
volver(PAGINA_CERTIFICADOS);
