<?php
/* Modelo: anulación de certificados (no se borra el registro; pasa estado a "anulado"). */

function certificados_anular(PDO $db, int $id): void
{
    $db->prepare("UPDATE certificados SET estado = 'anulado' WHERE id = ?")->execute([$id]);
}
