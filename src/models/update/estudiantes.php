<?php
/* Modelo: edición de estudiantes. $d = datos ya validados: ['dni', 'nombre', 'correo', 'celular', 'estado'] */

// Lanza PDOException 1062 si el DNI o el correo ya pertenecen a otro estudiante.
function estudiantes_actualizar(PDO $db, int $id, array $d): void
{
    $st = $db->prepare('UPDATE estudiantes SET dni = :dni, nombre = :nombre, correo = :correo, celular = :celular, estado = :estado WHERE id = :id');
    $st->execute([
        'id'      => $id,
        'dni'     => $d['dni'],
        'nombre'  => $d['nombre'],
        'correo'  => $d['correo'],
        'celular' => $d['celular'],
        'estado'  => $d['estado'],
    ]);
}
