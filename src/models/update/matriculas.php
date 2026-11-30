<?php
/* Modelo: aprobación de matrículas (requisito para emitir certificados). */

function matriculas_buscar_par(PDO $db, int $estudiante_id, int $curso_id): ?array
{
    $st = $db->prepare('SELECT id, estudiante_id, curso_id, aprobado FROM matriculas WHERE estudiante_id = ? AND curso_id = ? LIMIT 1');
    $st->execute([$estudiante_id, $curso_id]);
    return $st->fetch() ?: null;
}

function matriculas_aprobar(PDO $db, int $id): void
{
    $db->prepare('UPDATE matriculas SET aprobado = 1 WHERE id = ?')->execute([$id]);
}
