<?php
/* Modelo: lectura de estudiantes. $f = filtros ya validados: ['q' => '', 'estado' => '', 'desde' => 'AAAA-MM-DD', 'hasta' => 'AAAA-MM-DD'] */

// Arma el WHERE de los filtros (compartido por la lista y el total)
function estudiantes_where(array $f): array
{
    $sql = [];
    $p = [];
    if ($f['q'] !== '') {
        $sql[] = '(dni LIKE :q1 OR nombre LIKE :q2)';
        $p['q1'] = $p['q2'] = '%' . addcslashes($f['q'], '%_\\') . '%';
    }
    if ($f['estado'] !== '') { $sql[] = 'estado = :estado'; $p['estado'] = $f['estado']; }
    if ($f['desde'] !== '')  { $sql[] = 'registro >= :desde'; $p['desde'] = $f['desde']; }
    if ($f['hasta'] !== '')  { $sql[] = 'registro <= :hasta'; $p['hasta'] = $f['hasta']; }
    return [$sql ? 'WHERE ' . implode(' AND ', $sql) : '', $p];
}

function estudiantes_listar(PDO $db, array $f, int $limite, int $inicio): array
{
    [$where, $p] = estudiantes_where($f);
    $st = $db->prepare("SELECT id, dni, nombre, correo, celular, estado, registro FROM estudiantes $where ORDER BY id DESC LIMIT :limite OFFSET :inicio");
    foreach ($p as $k => $v) $st->bindValue($k, $v);
    $st->bindValue('limite', $limite, PDO::PARAM_INT);
    $st->bindValue('inicio', $inicio, PDO::PARAM_INT);
    $st->execute();
    return $st->fetchAll();
}

function estudiantes_contar(PDO $db, array $f): int
{
    [$where, $p] = estudiantes_where($f);
    $st = $db->prepare("SELECT COUNT(*) FROM estudiantes $where");
    $st->execute($p);
    return (int) $st->fetchColumn();
}

// Totales por estado para la cabecera (sin filtros): ['registrados' => n, 'matriculado' => n, ...]
function estudiantes_conteo(PDO $db): array
{
    $c = ['registrados' => 0, 'matriculado' => 0, 'pendiente' => 0, 'inactivo' => 0];
    foreach ($db->query('SELECT estado, COUNT(*) AS n FROM estudiantes GROUP BY estado') as $r) {
        $c[$r['estado']] = (int) $r['n'];
        $c['registrados'] += (int) $r['n'];
    }
    return $c;
}

function estudiantes_buscar(PDO $db, int $id): ?array
{
    $st = $db->prepare('SELECT id, dni, nombre, correo, celular, estado, registro FROM estudiantes WHERE id = ?');
    $st->execute([$id]);
    return $st->fetch() ?: null;
}

// Para los <select> de otras secciones (pagos, certificados): [['id', 'nombre', 'dni', 'estado'], ...]
function estudiantes_opciones(PDO $db): array
{
    return $db->query('SELECT id, nombre, dni, estado FROM estudiantes ORDER BY nombre')->fetchAll();
}
