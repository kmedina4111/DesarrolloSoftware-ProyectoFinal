<?php
/* Modelo: lectura de cursos. $f = filtros ya validados:
   ['q' => '', 'modalidad' => '', 'duracion' => '', 'costo' => '', 'estado' => ''] */

// Para los <select> de otras secciones (pagos, certificados): [['id', 'nombre', 'costo', 'activo'], ...]
function cursos_opciones(PDO $db): array
{
    return $db->query('SELECT id, nombre, costo, activo FROM cursos ORDER BY nombre')->fetchAll();
}

function cursos_buscar(PDO $db, int $id): ?array
{
    $st = $db->prepare('SELECT id, nombre, descripcion, modalidad, semanas, costo, cupo, activo FROM cursos WHERE id = ?');
    $st->execute([$id]);
    return $st->fetch() ?: null;
}

// Arma el WHERE de los filtros (compartido por la lista y el total)
function cursos_where(array $f): array
{
    $sql = [];
    $p = [];
    if ($f['q'] !== '') {
        $sql[] = 'c.nombre LIKE :q';
        $p['q'] = '%' . addcslashes($f['q'], '%_\\') . '%';
    }
    if ($f['modalidad'] !== '') {
        $sql[] = 'c.modalidad = :modalidad';
        $p['modalidad'] = $f['modalidad'];
    }
    if ($f['duracion'] === 'corta') {
        $sql[] = 'c.semanas <= 6';
    } elseif ($f['duracion'] === 'media') {
        $sql[] = 'c.semanas BETWEEN 7 AND 10';
    } elseif ($f['duracion'] === 'larga') {
        $sql[] = 'c.semanas > 10';
    }
    if ($f['costo'] === 'bajo') {
        $sql[] = 'c.costo <= 300';
    } elseif ($f['costo'] === 'medio') {
        $sql[] = 'c.costo > 300 AND c.costo <= 500';
    } elseif ($f['costo'] === 'alto') {
        $sql[] = 'c.costo > 500';
    }
    if ($f['estado'] === 'activo') {
        $sql[] = 'c.activo = 1';
    } elseif ($f['estado'] === 'inactivo') {
        $sql[] = 'c.activo = 0';
    }
    return [$sql ? 'WHERE ' . implode(' AND ', $sql) : '', $p];
}

function cursos_listar(PDO $db, array $f, int $limite, int $inicio): array
{
    [$where, $p] = cursos_where($f);
    $st = $db->prepare("SELECT c.id, c.nombre, c.descripcion, c.modalidad, c.semanas, c.costo, c.cupo, c.activo,
                               (SELECT COUNT(*) FROM matriculas m WHERE m.curso_id = c.id) AS inscritos
                        FROM cursos c
                        $where
                        ORDER BY c.id DESC
                        LIMIT :limite OFFSET :inicio");
    foreach ($p as $k => $v) $st->bindValue($k, $v);
    $st->bindValue('limite', $limite, PDO::PARAM_INT);
    $st->bindValue('inicio', $inicio, PDO::PARAM_INT);
    $st->execute();
    return $st->fetchAll();
}

function cursos_contar(PDO $db, array $f): int
{
    [$where, $p] = cursos_where($f);
    $st = $db->prepare("SELECT COUNT(*) FROM cursos c $where");
    $st->execute($p);
    return (int) $st->fetchColumn();
}

// Totales para la cabecera (sin filtros): ['activos' => n, 'inactivos' => n, 'inscritos' => n]
function cursos_conteo(PDO $db): array
{
    $c = ['activos' => 0, 'inactivos' => 0, 'inscritos' => 0];
    foreach ($db->query('SELECT activo, COUNT(*) AS n FROM cursos GROUP BY activo') as $r) {
        $c[$r['activo'] ? 'activos' : 'inactivos'] = (int) $r['n'];
    }
    $c['inscritos'] = (int) $db->query('SELECT COUNT(*) FROM matriculas')->fetchColumn();
    return $c;
}

function cursos_inscritos(PDO $db, int $id): int
{
    $st = $db->prepare('SELECT COUNT(*) FROM matriculas WHERE curso_id = ?');
    $st->execute([$id]);
    return (int) $st->fetchColumn();
}
