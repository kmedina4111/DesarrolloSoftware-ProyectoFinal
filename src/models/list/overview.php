<?php
/* Modelo: consultas SQL para el Dashboard (src/pages/overview.php). */

// Condición SQL de fecha según el periodo seleccionado (lista blanca cerrada)
function overview_rango(string $periodo, string $col): string
{
    return match ($periodo) {
        'hoy'    => "$col = CURDATE()",
        'semana' => "$col >= CURDATE() - INTERVAL 6 DAY AND $col <= CURDATE()",
        'anio'   => "$col >= DATE_FORMAT(CURDATE(), '%Y-01-01') AND $col < DATE_FORMAT(CURDATE(), '%Y-01-01') + INTERVAL 1 YEAR",
        default  => "$col >= DATE_FORMAT(CURDATE(), '%Y-%m-01') AND $col < DATE_FORMAT(CURDATE(), '%Y-%m-01') + INTERVAL 1 MONTH",
    };
}

function overview_resumen(PDO $db, string $periodo): array
{
    $etiqueta = match ($periodo) {
        'hoy'    => 'hoy',
        'semana' => 'últimos 7 días',
        'anio'   => 'este año',
        default  => 'este mes',
    };

    $est_total = (int) $db->query('SELECT COUNT(*) FROM estudiantes')->fetchColumn();
    $est_periodo = (int) $db->query('SELECT COUNT(*) FROM estudiantes WHERE ' . overview_rango($periodo, 'registro'))->fetchColumn();

    $st_pagos = $db->query("SELECT COUNT(*) AS n, COALESCE(SUM(monto), 0) AS total
                            FROM pagos
                            WHERE estado = 'validado' AND " . overview_rango($periodo, 'fecha'))->fetch();
    $pagos_n = (int) ($st_pagos['n'] ?? 0);
    $pagos_monto = (float) ($st_pagos['total'] ?? 0);

    $cursos_activos = (int) $db->query('SELECT COUNT(*) FROM cursos WHERE activo = 1')->fetchColumn();
    $matriculas_total = (int) $db->query('SELECT COUNT(*) FROM matriculas')->fetchColumn();

    $certs_periodo = (int) $db->query('SELECT COUNT(*) FROM certificados WHERE ' . overview_rango($periodo, 'fecha'))->fetchColumn();
    $certs_vigentes = (int) $db->query("SELECT COUNT(*) FROM certificados WHERE estado IN ('vigente', 'regenerado')")->fetchColumn();

    return [
        ['Estudiantes registrados', 'fi-rr-users', number_format($est_total), "+{$est_periodo} ({$etiqueta})"],
        ['Pagos validados', 'fi-rr-credit-card', number_format($pagos_n), 'S/ ' . number_format($pagos_monto, 2) . " ({$etiqueta})"],
        ['Cursos activos', 'fi-rr-book-alt', number_format($cursos_activos), number_format($matriculas_total) . ' matrículas totales'],
        ['Certificados emitidos', 'fi-rr-diploma', number_format($certs_periodo), number_format($certs_vigentes) . ' vigentes en total'],
    ];
}

function overview_pagos_pendientes(PDO $db, int $limite = 5): array
{
    $st = $db->prepare("SELECT e.nombre AS cliente, c.nombre AS curso, p.monto
                        FROM pagos p
                        JOIN estudiantes e ON e.id = p.estudiante_id
                        JOIN cursos c ON c.id = p.curso_id
                        WHERE p.estado = 'pendiente'
                        ORDER BY p.fecha DESC, p.id DESC
                        LIMIT :limite");
    $st->bindValue('limite', $limite, PDO::PARAM_INT);
    $st->execute();
    return $st->fetchAll();
}

function overview_cursos(PDO $db, int $limite = 5): array
{
    $st = $db->prepare('SELECT c.nombre, c.cupo,
                               (SELECT COUNT(*) FROM matriculas m WHERE m.curso_id = c.id) AS inscritos
                        FROM cursos c
                        WHERE c.activo = 1
                        ORDER BY inscritos DESC, c.id DESC
                        LIMIT :limite');
    $st->bindValue('limite', $limite, PDO::PARAM_INT);
    $st->execute();
    return $st->fetchAll();
}

function overview_hace(string $fecha): string
{
    $hoy = new DateTimeImmutable('today');
    $dt = DateTimeImmutable::createFromFormat('!Y-m-d', $fecha);
    if (!$dt) return $fecha;
    $dias = (int) $dt->diff($hoy)->format('%r%a');
    if ($dias <= 0) return 'Hoy';
    if ($dias === 1) return 'Ayer';
    if ($dias <= 30) return "Hace {$dias} días";
    return $dt->format('d/m/Y');
}

function overview_actividad(PDO $db, int $limite = 6): array
{
    $sql = "(SELECT 'estudiante' AS tipo, CONCAT('Nuevo estudiante: ', nombre) AS texto, registro AS fecha, id AS orden_id
             FROM estudiantes)
            UNION ALL
            (SELECT 'pago' AS tipo, CONCAT('Pago ', p.ref, ' (', p.estado, ') — ', e.nombre) AS texto, p.fecha, p.id AS orden_id
             FROM pagos p
             JOIN estudiantes e ON e.id = p.estudiante_id)
            UNION ALL
            (SELECT 'certificado' AS tipo, CONCAT('Certificado ', ct.codigo, ' — ', e.nombre) AS texto, ct.fecha, ct.id AS orden_id
             FROM certificados ct
             JOIN estudiantes e ON e.id = ct.estudiante_id)
            UNION ALL
            (SELECT 'curso' AS tipo, CONCAT(e.nombre, ' matriculado en ', c.nombre) AS texto, m.fecha, m.id AS orden_id
             FROM matriculas m
             JOIN estudiantes e ON e.id = m.estudiante_id
             JOIN cursos c ON c.id = m.curso_id)
            ORDER BY fecha DESC, orden_id DESC
            LIMIT :limite";
    $st = $db->prepare($sql);
    $st->bindValue('limite', $limite, PDO::PARAM_INT);
    $st->execute();
    return array_map(fn(array $r): array => [
        'tipo'  => $r['tipo'],
        'texto' => $r['texto'],
        'hace'  => overview_hace($r['fecha']),
    ], $st->fetchAll());
}
