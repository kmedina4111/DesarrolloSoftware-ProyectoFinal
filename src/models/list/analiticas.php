<?php
/* Modelo: consultas SQL analíticas para src/pages/analiticas.php. */

function analiticas_rango(string $periodo, string $col): string
{
    return match ($periodo) {
        '3m'   => "$col >= CURDATE() - INTERVAL 3 MONTH",
        '6m'   => "$col >= CURDATE() - INTERVAL 6 MONTH",
        'anio' => "$col >= DATE_FORMAT(CURDATE(), '%Y-01-01') AND $col < DATE_FORMAT(CURDATE(), '%Y-01-01') + INTERVAL 1 YEAR",
        default => '1 = 1',
    };
}

function analiticas_kpis(PDO $db, string $periodo): array
{
    $rango_pagos = analiticas_rango($periodo, 'fecha');
    $rango_mat = analiticas_rango($periodo, 'fecha');
    $rango_cert = analiticas_rango($periodo, 'fecha');

    $pagos = $db->query("SELECT COUNT(*) AS n, COALESCE(SUM(monto), 0) AS total, COALESCE(AVG(monto), 0) AS promedio
                         FROM pagos
                         WHERE estado = 'validado' AND $rango_pagos")->fetch();
    $mat = $db->query("SELECT COUNT(*) AS total, COALESCE(SUM(aprobado), 0) AS aprobados
                       FROM matriculas
                       WHERE $rango_mat")->fetch();
    $certs = (int) $db->query("SELECT COUNT(*) FROM certificados
                               WHERE estado IN ('vigente', 'regenerado') AND $rango_cert")->fetchColumn();
    $cupo_total = (int) $db->query('SELECT COALESCE(SUM(cupo), 0) FROM cursos WHERE activo = 1')->fetchColumn();
    $inscritos_activos = (int) $db->query('SELECT COUNT(*) FROM matriculas m JOIN cursos c ON c.id = m.curso_id WHERE c.activo = 1')->fetchColumn();

    $mat_total = (int) ($mat['total'] ?? 0);
    $mat_aprob = (int) ($mat['aprobados'] ?? 0);
    $tasa_aprob = $mat_total > 0 ? round(($mat_aprob / $mat_total) * 100) : 0;
    $tasa_cert = $mat_aprob > 0 ? min(100, round(($certs / $mat_aprob) * 100)) : 0;
    $tasa_ocup = $cupo_total > 0 ? min(100, round(($inscritos_activos / $cupo_total) * 100)) : 0;

    return [
        ['Ingresos validados', 'fi-rr-chart-line-up', 'S/ ' . number_format((float) ($pagos['total'] ?? 0), 2), 'Ticket prom. S/ ' . number_format((float) ($pagos['promedio'] ?? 0), 2)],
        ['Tasa de aprobación', 'fi-rr-graduation-cap', $tasa_aprob . '%', "{$mat_aprob} de {$mat_total} matrículas"],
        ['Tasa de certificación', 'fi-rr-diploma', $tasa_cert . '%', "{$certs} vigentes sobre {$mat_aprob} aprobados"],
        ['Ocupación de cupos', 'fi-rr-users', $tasa_ocup . '%', "{$inscritos_activos} de {$cupo_total} cupos activos"],
    ];
}

// Serie mensual de ingresos validados (últimos 6 meses o todo el periodo)
function analiticas_ingresos_mensuales(PDO $db, string $periodo): array
{
    $rango = analiticas_rango($periodo, 'fecha');
    $meses_es = ['01' => 'Ene', '02' => 'Feb', '03' => 'Mar', '04' => 'Abr', '05' => 'May', '06' => 'Jun',
                 '07' => 'Jul', '08' => 'Ago', '09' => 'Sep', '10' => 'Oct', '11' => 'Nov', '12' => 'Dic'];

    $sql = "SELECT DATE_FORMAT(fecha, '%Y-%m') AS ym, COUNT(*) AS pagos, COALESCE(SUM(monto), 0) AS total
            FROM pagos
            WHERE estado = 'validado' AND $rango
            GROUP BY ym
            ORDER BY ym ASC";
    $filas = $db->query($sql)->fetchAll();

    return array_map(static function (array $r) use ($meses_es): array {
        [$y, $m] = explode('-', $r['ym']);
        return [
            'ym'       => $r['ym'],
            'etiqueta' => ($meses_es[$m] ?? $m) . ' ' . substr($y, 2),
            'pagos'    => (int) $r['pagos'],
            'total'    => round((float) $r['total'], 2),
        ];
    }, $filas);
}

// Distribución de ingresos validados por método de pago
function analiticas_por_metodo(PDO $db, string $periodo): array
{
    $rango = analiticas_rango($periodo, 'fecha');
    $etiquetas = ['transferencia' => 'Transferencia', 'yape' => 'Yape', 'plin' => 'Plin', 'tarjeta' => 'Tarjeta', 'efectivo' => 'Efectivo'];
    $filas = $db->query("SELECT metodo, COUNT(*) AS n, COALESCE(SUM(monto), 0) AS total
                         FROM pagos
                         WHERE estado = 'validado' AND $rango
                         GROUP BY metodo
                         ORDER BY total DESC")->fetchAll();
    $suma = array_sum(array_map(fn(array $r): float => (float) $r['total'], $filas));

    return array_map(static function (array $r) use ($etiquetas, $suma): array {
        $total = (float) $r['total'];
        return [
            'metodo' => $etiquetas[$r['metodo']] ?? $r['metodo'],
            'n'      => (int) $r['n'],
            'total'  => $total,
            'pct'    => $suma > 0 ? (int) round(($total / $suma) * 100) : 0,
        ];
    }, $filas);
}

// Embudo académico: Estudiantes -> Matrículas -> Aprobados -> Certificados vigentes
function analiticas_embudo(PDO $db, string $periodo): array
{
    $est = (int) $db->query('SELECT COUNT(*) FROM estudiantes WHERE ' . analiticas_rango($periodo, 'registro'))->fetchColumn();
    $mat = (int) $db->query('SELECT COUNT(*) FROM matriculas WHERE ' . analiticas_rango($periodo, 'fecha'))->fetchColumn();
    $aprob = (int) $db->query('SELECT COUNT(*) FROM matriculas WHERE aprobado = 1 AND ' . analiticas_rango($periodo, 'fecha'))->fetchColumn();
    $certs = (int) $db->query("SELECT COUNT(*) FROM certificados WHERE estado IN ('vigente', 'regenerado') AND " . analiticas_rango($periodo, 'fecha'))->fetchColumn();

    $base = max(1, $est, $mat);
    return [
        ['etapa' => 'Estudiantes registrados', 'valor' => $est,   'pct' => (int) round(($est / $base) * 100)],
        ['etapa' => 'Matrículas (pago validado)', 'valor' => $mat, 'pct' => (int) round(($mat / $base) * 100)],
        ['etapa' => 'Cursos aprobados',        'valor' => $aprob, 'pct' => (int) round(($aprob / $base) * 100)],
        ['etapa' => 'Certificados vigentes',   'valor' => $certs, 'pct' => (int) round(($certs / $base) * 100)],
    ];
}

// Rendimiento por curso: inscritos, aprobados, cupo e ingresos validados en el periodo
function analiticas_cursos(PDO $db, string $periodo): array
{
    $rango_pagos = analiticas_rango($periodo, 'p.fecha');
    $sql = "SELECT c.id, c.nombre, c.modalidad, c.cupo, c.activo,
                   (SELECT COUNT(*) FROM matriculas m WHERE m.curso_id = c.id) AS inscritos,
                   (SELECT COALESCE(SUM(m.aprobado), 0) FROM matriculas m WHERE m.curso_id = c.id) AS aprobados,
                   (SELECT COALESCE(SUM(p.monto), 0) FROM pagos p WHERE p.curso_id = c.id AND p.estado = 'validado' AND $rango_pagos) AS ingresos
            FROM cursos c
            ORDER BY ingresos DESC, inscritos DESC";
    return $db->query($sql)->fetchAll();
}

// Distribución de estudiantes por estado y cursos por modalidad
function analiticas_distribucion(PDO $db): array
{
    $estados_lbl = ['matriculado' => 'Matriculados', 'pendiente' => 'Pendientes', 'inactivo' => 'Inactivos'];
    $est_rows = $db->query('SELECT estado, COUNT(*) AS n FROM estudiantes GROUP BY estado')->fetchAll();
    $est_total = max(1, array_sum(array_map(fn(array $r): int => (int) $r['n'], $est_rows)));
    $estudiantes = [];
    foreach ($estados_lbl as $k => $lbl) {
        $n = 0;
        foreach ($est_rows as $r) if ($r['estado'] === $k) $n = (int) $r['n'];
        $estudiantes[] = ['clave' => $k, 'etiqueta' => $lbl, 'n' => $n, 'pct' => (int) round(($n / $est_total) * 100)];
    }

    $mod_lbl = ['virtual' => 'Virtual', 'presencial' => 'Presencial', 'hibrido' => 'Híbrido'];
    $mod_rows = $db->query('SELECT modalidad, COUNT(*) AS n FROM cursos WHERE activo = 1 GROUP BY modalidad')->fetchAll();
    $mod_total = max(1, array_sum(array_map(fn(array $r): int => (int) $r['n'], $mod_rows)));
    $modalidades = [];
    foreach ($mod_lbl as $k => $lbl) {
        $n = 0;
        foreach ($mod_rows as $r) if ($r['modalidad'] === $k) $n = (int) $r['n'];
        $modalidades[] = ['clave' => $k, 'etiqueta' => $lbl, 'n' => $n, 'pct' => (int) round(($n / $mod_total) * 100)];
    }

    return ['estudiantes' => $estudiantes, 'modalidades' => $modalidades];
}
