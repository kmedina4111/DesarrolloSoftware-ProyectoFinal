<?php
/* Modelo: alta de cursos. $d = datos ya validados: ['nombre', 'descripcion', 'modalidad', 'semanas', 'costo', 'cupo', 'activo'] */

// Devuelve el id nuevo. Lanza PDOException 1062 si el nombre ya existe.
function cursos_crear(PDO $db, array $d): int
{
    $st = $db->prepare('INSERT INTO cursos (nombre, descripcion, modalidad, semanas, costo, cupo, activo)
                        VALUES (:nombre, :descripcion, :modalidad, :semanas, :costo, :cupo, :activo)');
    $st->execute([
        'nombre'      => $d['nombre'],
        'descripcion' => $d['descripcion'] !== '' ? $d['descripcion'] : null,
        'modalidad'   => $d['modalidad'],
        'semanas'     => $d['semanas'],
        'costo'       => $d['costo'],
        'cupo'        => $d['cupo'],
        'activo'      => $d['activo'],
    ]);
    return (int) $db->lastInsertId();
}
