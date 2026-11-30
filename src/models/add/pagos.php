<?php
/* Modelo: alta de pagos. $d = datos ya validados: ['estudiante_id', 'curso_id', 'monto', 'metodo', 'fecha', 'comprobante' (nombre de archivo o null)] */

// Crea el pago como "pendiente" y le asigna la referencia REF-0001, REF-0002... a partir de su id. Devuelve [id, ref].
function pagos_crear(PDO $db, array $d): array
{
    $db->beginTransaction();
    try {
        // La referencia depende del id, que solo se conoce tras insertar: se usa una temporal única y luego se reemplaza
        $st = $db->prepare("INSERT INTO pagos (ref, estudiante_id, curso_id, monto, metodo, fecha, comprobante, estado)
                            VALUES (:ref, :estudiante_id, :curso_id, :monto, :metodo, :fecha, :comprobante, 'pendiente')");
        $st->execute([
            'ref' => 'TMP-' . bin2hex(random_bytes(8)),
            'estudiante_id' => $d['estudiante_id'], 'curso_id' => $d['curso_id'], 'monto' => $d['monto'],
            'metodo' => $d['metodo'], 'fecha' => $d['fecha'], 'comprobante' => $d['comprobante'],
        ]);
        $id = (int) $db->lastInsertId();
        $ref = 'REF-' . str_pad((string) $id, 4, '0', STR_PAD_LEFT);
        $db->prepare('UPDATE pagos SET ref = ? WHERE id = ?')->execute([$ref, $id]);
        $db->commit();
        return [$id, $ref];
    } catch (Throwable $e) {
        $db->rollBack();
        throw $e;
    }
}
