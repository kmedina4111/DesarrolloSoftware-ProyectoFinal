<?php
/* Modelo: alta de estudiantes. $d = datos ya validados: ['dni', 'nombre', 'correo', 'celular', 'estado'] */

// Devuelve el id nuevo. Lanza PDOException 1062 si el DNI o el correo ya existen.
function estudiantes_crear(PDO $db, array $d): int
{
    $st = $db->prepare('INSERT INTO estudiantes (dni, nombre, correo, celular, estado, registro)
                        VALUES (:dni, :nombre, :correo, :celular, :estado, CURDATE())');
    $st->execute([
        'dni'     => $d['dni'],
        'nombre'  => $d['nombre'],
        'correo'  => $d['correo'],
        'celular' => $d['celular'],
        'estado'  => $d['estado'],
    ]);
    return (int) $db->lastInsertId();
}
