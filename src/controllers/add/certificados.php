<?php
/* Controlador: POST del formulario "Emitir certificado" → valida requisitos y emite el certificado. */
require_once __DIR__ . '/../../config.php/auth.php';
require_once __DIR__ . '/../../connection/connection.php';
require_once __DIR__ . '/../../models/list/estudiantes.php';
require_once __DIR__ . '/../../models/list/cursos.php';
require_once __DIR__ . '/../../models/list/certificados.php';
require_once __DIR__ . '/../validate/certificados.php';
require_once __DIR__ . '/../../models/add/certificados.php';

exigir_login();
const PAGINA_CERTIFICADOS = BASE . '/src/pages/certificados.php';
exigir_post(PAGINA_CERTIFICADOS);

$db = db();
[$datos, $error] = certificados_validar_emision($db, $_POST);
if ($error) {
    flash('error', $error, $datos);
    volver(PAGINA_CERTIFICADOS);
}

[, $codigo] = certificados_crear($db, $datos);
flash('ok', "Se emitió el certificado {$codigo}.");
volver(PAGINA_CERTIFICADOS);
