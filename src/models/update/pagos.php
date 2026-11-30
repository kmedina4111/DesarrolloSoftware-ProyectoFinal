<?php
/* Modelo: edición y validación de pagos. $d = datos ya validados: ['estudiante_id', 'curso_id', 'monto', 'metodo', 'fecha', 'comprobante'];
   'comprobante' = null conserva el archivo actual. */

function pagos_actualizar(PDO $db, int $id, array $d): void
{
    $st = $db->prepare('UPDATE pagos SET estudiante_id = :estudiante_id, curso_id = :curso_id, monto = :monto, metodo = :metodo,
                               fecha = :fecha, comprobante = COALESCE(:comprobante, comprobante)
                        WHERE id = :id');
    $st->execute([
        'id' => $id, 'estudiante_id' => $d['estudiante_id'], 'curso_id' => $d['curso_id'], 'monto' => $d['monto'],
        'metodo' => $d['metodo'], 'fecha' => $d['fecha'], 'comprobante' => $d['comprobante'],
    ]);
}

// Guarda los datos revisados y marca el pago como "validado". En la misma transacción matricula al estudiante
// en el curso (si no lo estaba) y lo pasa de "pendiente" a "matriculado".
function pagos_validar(PDO $db, int $id, array $d): void
{
    $db->beginTransaction();
    try {
        pagos_actualizar($db, $id, $d);
        $db->prepare("UPDATE pagos SET estado = 'validado' WHERE id = ?")->execute([$id]);
        $db->prepare('INSERT INTO matriculas (estudiante_id, curso_id, fecha) VALUES (?, ?, CURDATE())
                      ON DUPLICATE KEY UPDATE id = id')->execute([$d['estudiante_id'], $d['curso_id']]);
        $db->prepare("UPDATE estudiantes SET estado = 'matriculado' WHERE id = ? AND estado = 'pendiente'")->execute([$d['estudiante_id']]);
        $db->commit();
    } catch (Throwable $e) {
        $db->rollBack();
        throw $e;
    }
}
