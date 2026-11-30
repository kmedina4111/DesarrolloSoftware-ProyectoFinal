<?php
/* Modelo: emisión de certificados. $d = datos ya validados: ['estudiante_id', 'curso_id', 'fecha'] */

// Emite el certificado como "vigente" y genera SD-<año>-<id con 4 dígitos> dentro de una transacción. Devuelve [id, codigo].
function certificados_crear(PDO $db, array $d): array
{
    $db->beginTransaction();
    try {
        $st = $db->prepare("INSERT INTO certificados (codigo, estudiante_id, curso_id, fecha, estado, pdf)
                            VALUES (:codigo, :estudiante_id, :curso_id, :fecha, 'vigente', NULL)");
        $st->execute([
            'codigo'        => 'TMP-' . bin2hex(random_bytes(8)),
            'estudiante_id' => $d['estudiante_id'],
            'curso_id'      => $d['curso_id'],
            'fecha'         => $d['fecha'],
        ]);
        $id = (int) $db->lastInsertId();
        $anio = substr($d['fecha'], 0, 4);
        $codigo = 'SD-' . $anio . '-' . str_pad((string) $id, 4, '0', STR_PAD_LEFT);
        $db->prepare('UPDATE certificados SET codigo = ? WHERE id = ?')->execute([$codigo, $id]);
        $db->commit();
        return [$id, $codigo];
    } catch (Throwable $e) {
        $db->rollBack();
        throw $e;
    }
}
