<?php
/* Modelo: baja de estudiantes */

// Lanza PDOException 1451 si el estudiante tiene matrículas, pagos o certificados (FK RESTRICT).
function estudiantes_eliminar(PDO $db, int $id): void
{
    $db->prepare('DELETE FROM estudiantes WHERE id = ?')->execute([$id]);
}

// Baja lógica: conserva el historial (pagos, certificados) y lo marca como inactivo
function estudiantes_inactivar(PDO $db, int $id): void
{
    $db->prepare("UPDATE estudiantes SET estado = 'inactivo' WHERE id = ?")->execute([$id]);
}
