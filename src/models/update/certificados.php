<?php
/* Modelo: regeneración de certificados (conserva código, estudiante y curso; cambia fecha y pasa estado a "regenerado"). */

function certificados_regenerar(PDO $db, int $id, string $fecha): void
{
    $st = $db->prepare("UPDATE certificados SET fecha = :fecha, estado = 'regenerado' WHERE id = :id");
    $st->execute(['id' => $id, 'fecha' => $fecha]);
}
