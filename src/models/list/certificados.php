<?php
/* Modelo: lectura de certificados, conteos de cabecera, requisitos y vista previa del siguiente código.
   $f = filtros ya validados: ['q' => '', 'curso' => 0, 'periodo' => '', 'estado' => ''] */

const CERTIFICADOS_SELECT = 'SELECT ct.id, ct.codigo, ct.estudiante_id, e.nombre AS estudiante, e.dni,
                                    ct.curso_id, c.nombre AS curso, c.semanas, c.modalidad, ct.fecha, ct.estado, ct.pdf
                             FROM certificados ct
                             JOIN estudiantes e ON e.id = ct.estudiante_id
                             JOIN cursos c ON c.id = ct.curso_id';

// Arma el WHERE de los filtros (compartido por la lista y el total)
function certificados_where(array $f): array
{
    $sql = [];
    $p = [];
    if ($f['q'] !== '') {
        $sql[] = '(ct.codigo LIKE :q1 OR e.dni LIKE :q2)';
        $p['q1'] = $p['q2'] = '%' . addcslashes($f['q'], '%_\\') . '%';
    }
    if ($f['curso'] > 0) {
        $sql[] = 'ct.curso_id = :curso';
        $p['curso'] = $f['curso'];
    }
    if ($f['periodo'] === 'mes') {
        $sql[] = "ct.fecha >= DATE_FORMAT(CURDATE(), '%Y-%m-01') AND ct.fecha < DATE_FORMAT(CURDATE(), '%Y-%m-01') + INTERVAL 1 MONTH";
    } elseif ($f['periodo'] === 'trimestre') {
        $sql[] = 'ct.fecha >= CURDATE() - INTERVAL 3 MONTH';
    } elseif ($f['periodo'] === 'anio') {
        $sql[] = "ct.fecha >= DATE_FORMAT(CURDATE(), '%Y-01-01') AND ct.fecha < DATE_FORMAT(CURDATE(), '%Y-01-01') + INTERVAL 1 YEAR";
    }
    if ($f['estado'] !== '') {
        $sql[] = 'ct.estado = :estado';
        $p['estado'] = $f['estado'];
    }
    return [$sql ? 'WHERE ' . implode(' AND ', $sql) : '', $p];
}

function certificados_listar(PDO $db, array $f, int $limite, int $inicio): array
{
    [$where, $p] = certificados_where($f);
    $st = $db->prepare(CERTIFICADOS_SELECT . " $where ORDER BY ct.fecha DESC, ct.id DESC LIMIT :limite OFFSET :inicio");
    foreach ($p as $k => $v) $st->bindValue($k, $v);
    $st->bindValue('limite', $limite, PDO::PARAM_INT);
    $st->bindValue('inicio', $inicio, PDO::PARAM_INT);
    $st->execute();
    return $st->fetchAll();
}

function certificados_contar(PDO $db, array $f): int
{
    [$where, $p] = certificados_where($f);
    $st = $db->prepare("SELECT COUNT(*) FROM certificados ct JOIN estudiantes e ON e.id = ct.estudiante_id $where");
    $st->execute($p);
    return (int) $st->fetchColumn();
}

// Totales para la cabecera (sin filtros): 'vigente' suma vigente + regenerado
function certificados_conteo(PDO $db): array
{
    $c = ['emitidos' => 0, 'vigente' => 0, 'anulado' => 0, 'mes' => 0];
    foreach ($db->query('SELECT estado, COUNT(*) AS n FROM certificados GROUP BY estado') as $r) {
        $n = (int) $r['n'];
        $c['emitidos'] += $n;
        if ($r['estado'] === 'anulado') {
            $c['anulado'] += $n;
        } else {
            $c['vigente'] += $n;
        }
    }
    $c['mes'] = (int) $db->query("SELECT COUNT(*) FROM certificados
                                  WHERE fecha >= DATE_FORMAT(CURDATE(), '%Y-%m-01')
                                    AND fecha < DATE_FORMAT(CURDATE(), '%Y-%m-01') + INTERVAL 1 MONTH")->fetchColumn();
    return $c;
}

function certificados_buscar(PDO $db, int $id): ?array
{
    $st = $db->prepare(CERTIFICADOS_SELECT . ' WHERE ct.id = ?');
    $st->execute([$id]);
    return $st->fetch() ?: null;
}

function certificados_activo_existe(PDO $db, int $estudiante_id, int $curso_id): bool
{
    $st = $db->prepare("SELECT 1 FROM certificados
                        WHERE estudiante_id = ? AND curso_id = ? AND estado IN ('vigente', 'regenerado')
                        LIMIT 1");
    $st->execute([$estudiante_id, $curso_id]);
    return (bool) $st->fetchColumn();
}

// Comprueba los dos requisitos para un par estudiante-curso en el servidor
function certificados_requisitos_par(PDO $db, int $estudiante_id, int $curso_id): array
{
    $stPago = $db->prepare("SELECT 1 FROM pagos WHERE estudiante_id = ? AND curso_id = ? AND estado = 'validado' LIMIT 1");
    $stPago->execute([$estudiante_id, $curso_id]);

    $stMat = $db->prepare('SELECT aprobado FROM matriculas WHERE estudiante_id = ? AND curso_id = ? LIMIT 1');
    $stMat->execute([$estudiante_id, $curso_id]);
    $mat = $stMat->fetch();

    return [
        'pago'     => (bool) $stPago->fetchColumn(),
        'aprobado' => $mat ? (bool) $mat['aprobado'] : false,
    ];
}

// Mapa para el formulario: ['<estudiante_id>-<curso_id>' => ['pago' => bool, 'aprobado' => bool], ...]
function certificados_requisitos_mapa(PDO $db): array
{
    $mapa = [];
    foreach ($db->query('SELECT estudiante_id, curso_id, aprobado FROM matriculas') as $r) {
        $k = $r['estudiante_id'] . '-' . $r['curso_id'];
        $mapa[$k] = ['pago' => false, 'aprobado' => (bool) $r['aprobado']];
    }
    foreach ($db->query("SELECT DISTINCT estudiante_id, curso_id FROM pagos WHERE estado = 'validado'") as $r) {
        $k = $r['estudiante_id'] . '-' . $r['curso_id'];
        if (!isset($mapa[$k])) $mapa[$k] = ['pago' => true, 'aprobado' => false];
        else $mapa[$k]['pago'] = true;
    }
    return $mapa;
}

// Código aproximado para la vista previa: año actual y MAX(id) + 1
function certificados_siguiente_codigo(PDO $db): string
{
    $siguiente = (int) $db->query('SELECT COALESCE(MAX(id), 0) + 1 FROM certificados')->fetchColumn();
    return 'SD-' . date('Y') . '-' . str_pad((string) $siguiente, 4, '0', STR_PAD_LEFT);
}
