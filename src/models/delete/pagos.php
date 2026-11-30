<?php
/* Modelo: anulación de pagos. Un pago es un registro contable: no se borra, se marca como "anulado". */

function pagos_anular(PDO $db, int $id): void
{
    $db->prepare("UPDATE pagos SET estado = 'anulado' WHERE id = ?")->execute([$id]);
}
