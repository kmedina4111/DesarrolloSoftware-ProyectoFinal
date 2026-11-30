<?php
/* Modelo: lectura de pagos. $f = filtros ya validados:
   ['q' => '', 'estado' => '', 'metodo' => '', 'curso' => 0, 'desde' => 'AAAA-MM-DD', 'hasta' => 'AAAA-MM-DD'] */

const PAGOS_SELECT = 'SELECT p.id, p.ref, p.estudiante_id, e.nombre AS estudiante, e.dni, p.curso_id, c.nombre AS curso,
                             p.monto, p.metodo, p.fecha, p.comprobante, p.estado
                      FROM pagos p
                      JOIN estudiantes e ON e.id = p.estudiante_id
                      JOIN cursos c ON c.id = p.curso_id';

// Arma el WHERE de los filtros (compartido por la lista y el total)
function pagos_where(array $f): array
{
    $sql = [];
    $p = [];
    if ($f['q'] !== '') {
        $sql[] = '(e.nombre LIKE :q1 OR e.dni LIKE :q2 OR p.ref LIKE :q3)';
        $p['q1'] = $p['q2'] = $p['q3'] = '%' . addcslashes($f['q'], '%_\\') . '%';
    }
    if ($f['estado'] !== '') { $sql[] = 'p.estado = :estado'; $p['estado'] = $f['estado']; }
    if ($f['metodo'] !== '') { $sql[] = 'p.metodo = :metodo'; $p['metodo'] = $f['metodo']; }
    if ($f['curso'] > 0)     { $sql[] = 'p.curso_id = :curso'; $p['curso'] = $f['curso']; }
    if ($f['desde'] !== '')  { $sql[] = 'p.fecha >= :desde'; $p['desde'] = $f['desde']; }
    if ($f['hasta'] !== '')  { $sql[] = 'p.fecha <= :hasta'; $p['hasta'] = $f['hasta']; }
    return [$sql ? 'WHERE ' . implode(' AND ', $sql) : '', $p];
}

function pagos_listar(PDO $db, array $f, int $limite, int $inicio): array
{
    [$where, $p] = pagos_where($f);
    $st = $db->prepare(PAGOS_SELECT . " $where ORDER BY p.fecha DESC, p.id DESC LIMIT :limite OFFSET :inicio");
    foreach ($p as $k => $v) $st->bindValue($k, $v);
    $st->bindValue('limite', $limite, PDO::PARAM_INT);
    $st->bindValue('inicio', $inicio, PDO::PARAM_INT);
    $st->execute();
    return $st->fetchAll();
}

function pagos_contar(PDO $db, array $f): int
{
    [$where, $p] = pagos_where($f);
    $st = $db->prepare("SELECT COUNT(*) FROM pagos p JOIN estudiantes e ON e.id = p.estudiante_id $where");
    $st->execute($p);
    return (int) $st->fetchColumn();
}

// Totales por estado para la cabecera (sin filtros): ['pendiente' => n, 'validado' => n, 'anulado' => n]
function pagos_conteo(PDO $db): array
{
    $c = ['pendiente' => 0, 'validado' => 0, 'anulado' => 0];
    foreach ($db->query('SELECT estado, COUNT(*) AS n FROM pagos GROUP BY estado') as $r) $c[$r['estado']] = (int) $r['n'];
    return $c;
}

// Suma de los pagos validados con fecha en el mes actual
function pagos_total_mes(PDO $db): float
{
    return (float) $db->query("SELECT COALESCE(SUM(monto), 0) FROM pagos
                               WHERE estado = 'validado' AND fecha >= DATE_FORMAT(CURDATE(), '%Y-%m-01')
                                 AND fecha < DATE_FORMAT(CURDATE(), '%Y-%m-01') + INTERVAL 1 MONTH")->fetchColumn();
}

function pagos_buscar(PDO $db, int $id): ?array
{
    $st = $db->prepare(PAGOS_SELECT . ' WHERE p.id = ?');
    $st->execute([$id]);
    return $st->fetch() ?: null;
}
