<?php
/* Modelo: edición de cursos. $d = datos ya validados: ['nombre', 'descripcion', 'modalidad', 'semanas', 'costo', 'cupo', 'activo'] */

// Lanza PDOException 1062 si el nombre ya pertenece a otro curso.
function cursos_actualizar(PDO $db, int $id, array $d): void
{
    $st = $db->prepare('UPDATE cursos
                        SET nombre = :nombre, descripcion = :descripcion, modalidad = :modalidad,
                            semanas = :semanas, costo = :costo, cupo = :cupo, activo = :activo
                        WHERE id = :id');
    $st->execute([
        'id'          => $id,
        'nombre'      => $d['nombre'],
        'descripcion' => $d['descripcion'] !== '' ? $d['descripcion'] : null,
        'modalidad'   => $d['modalidad'],
        'semanas'     => $d['semanas'],
        'costo'       => $d['costo'],
        'cupo'        => $d['cupo'],
        'activo'      => $d['activo'],
    ]);
}
