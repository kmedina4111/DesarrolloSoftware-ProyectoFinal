<?php
/* Modelo: desactivación y eliminación de cursos. */

function cursos_desactivar(PDO $db, int $id): void
{
    $db->prepare('UPDATE cursos SET activo = 0 WHERE id = ?')->execute([$id]);
}

// Lanza PDOException 1451 si el curso tiene matrículas, pagos o certificados (FK ON DELETE RESTRICT).
function cursos_eliminar(PDO $db, int $id): void
{
    $db->prepare('DELETE FROM cursos WHERE id = ?')->execute([$id]);
}
