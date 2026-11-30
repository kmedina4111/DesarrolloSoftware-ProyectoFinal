<?php
/* Helper compartido por exportar.php (Excel/CSV) y reporte.php (PDF imprimible).
   Obtiene el listado completo (sin paginación) del módulo solicitado, respetando los filtros de la URL. */
require_once __DIR__ . '/../../connection/connection.php';
require_once __DIR__ . '/../../models/list/estudiantes.php';
require_once __DIR__ . '/../../models/list/cursos.php';
require_once __DIR__ . '/../../models/list/pagos.php';
require_once __DIR__ . '/../../models/list/certificados.php';

const REPORTE_LIMITE_COMPLETO = 1000000;

function reporte_obtener_datos(string $modulo, array $get): ?array
{
    $filtro = fn(string $k): string => is_string($get[$k] ?? null) ? trim($get[$k]) : '';
    $fecha = fn(string $k): string => preg_match('/^\d{4}-\d{2}-\d{2}$/', $filtro($k)) ? $filtro($k) : '';
    $db = db();

    if ($modulo === 'estudiantes') {
        $estados = ['matriculado' => 'Matriculado', 'pendiente' => 'Pendiente', 'inactivo' => 'Inactivo'];
        $filtros = [
            'q'      => mb_substr($filtro('q'), 0, 120),
            'estado' => isset($estados[$filtro('estado')]) ? $filtro('estado') : '',
            'desde'  => $fecha('desde'),
            'hasta'  => $fecha('hasta'),
        ];
        $filas = estudiantes_listar($db, $filtros, REPORTE_LIMITE_COMPLETO, 0);
        return [
            'titulo'   => 'Reporte de Estudiantes',
            'archivo'  => 'estudiantes',
            'volver'   => url('/src/pages/clientes.php'),
            'columnas' => ['DNI', 'Nombres completos', 'Correo', 'Teléfono celular', 'Estado', 'Fecha de registro'],
            'filas'    => array_map(fn(array $e): array => [
                $e['dni'],
                $e['nombre'],
                $e['correo'],
                $e['celular'],
                $estados[$e['estado']] ?? $e['estado'],
                date('d/m/Y', strtotime($e['registro'])),
            ], $filas),
        ];
    }

    if ($modulo === 'cursos') {
        $modalidades = ['presencial' => 'Presencial', 'virtual' => 'Virtual', 'hibrido' => 'Híbrido'];
        $duraciones = ['corta' => true, 'media' => true, 'larga' => true];
        $costos = ['bajo' => true, 'medio' => true, 'alto' => true];
        $estados = ['activo' => 'Activo', 'inactivo' => 'Inactivo'];
        $filtros = [
            'q'         => mb_substr($filtro('q'), 0, 120),
            'modalidad' => isset($modalidades[$filtro('modalidad')]) ? $filtro('modalidad') : '',
            'duracion'  => isset($duraciones[$filtro('duracion')]) ? $filtro('duracion') : '',
            'costo'     => isset($costos[$filtro('costo')]) ? $filtro('costo') : '',
            'estado'    => isset($estados[$filtro('estado')]) ? $filtro('estado') : '',
        ];
        $filas = cursos_listar($db, $filtros, REPORTE_LIMITE_COMPLETO, 0);
        return [
            'titulo'   => 'Reporte de Cursos',
            'archivo'  => 'cursos',
            'volver'   => url('/src/pages/cursos.php'),
            'columnas' => ['Curso', 'Descripción', 'Modalidad', 'Duración (semanas)', 'Costo (S/)', 'Inscritos', 'Cupo', 'Estado'],
            'filas'    => array_map(fn(array $c): array => [
                $c['nombre'],
                $c['descripcion'] ?? '',
                $modalidades[$c['modalidad']] ?? $c['modalidad'],
                (string) (int) $c['semanas'],
                number_format((float) $c['costo'], 2, '.', ''),
                (string) (int) $c['inscritos'],
                (string) (int) $c['cupo'],
                $c['activo'] ? 'Activo' : 'Inactivo',
            ], $filas),
        ];
    }

    if ($modulo === 'pagos') {
        $estados = ['pendiente' => 'Pendiente', 'validado' => 'Validado', 'anulado' => 'Anulado'];
        $metodos = ['transferencia' => 'Transferencia', 'yape' => 'Yape', 'plin' => 'Plin', 'tarjeta' => 'Tarjeta', 'efectivo' => 'Efectivo'];
        $filtros = [
            'q'      => mb_substr($filtro('q'), 0, 120),
            'estado' => isset($estados[$filtro('estado')]) ? $filtro('estado') : '',
            'metodo' => isset($metodos[$filtro('metodo')]) ? $filtro('metodo') : '',
            'curso'  => max(0, (int) $filtro('curso')),
            'desde'  => $fecha('desde'),
            'hasta'  => $fecha('hasta'),
        ];
        $filas = pagos_listar($db, $filtros, REPORTE_LIMITE_COMPLETO, 0);
        return [
            'titulo'   => 'Reporte de Pagos',
            'archivo'  => 'pagos',
            'volver'   => url('/src/pages/pagos.php'),
            'columnas' => ['Referencia', 'Estudiante', 'DNI', 'Curso', 'Monto (S/)', 'Método de pago', 'Fecha', 'Estado'],
            'filas'    => array_map(fn(array $p): array => [
                $p['ref'],
                $p['estudiante'],
                $p['dni'],
                $p['curso'],
                number_format((float) $p['monto'], 2, '.', ''),
                $metodos[$p['metodo']] ?? $p['metodo'],
                date('d/m/Y', strtotime($p['fecha'])),
                $estados[$p['estado']] ?? $p['estado'],
            ], $filas),
        ];
    }

    if ($modulo === 'certificados') {
        $estados = ['vigente' => 'Vigente', 'regenerado' => 'Regenerado', 'anulado' => 'Anulado'];
        $periodos = ['mes' => true, 'trimestre' => true, 'anio' => true];
        $filtros = [
            'q'       => mb_substr($filtro('q'), 0, 120),
            'curso'   => max(0, (int) $filtro('curso')),
            'periodo' => isset($periodos[$filtro('periodo')]) ? $filtro('periodo') : '',
            'estado'  => isset($estados[$filtro('estado')]) ? $filtro('estado') : '',
        ];
        $filas = certificados_listar($db, $filtros, REPORTE_LIMITE_COMPLETO, 0);
        return [
            'titulo'   => 'Reporte de Certificados',
            'archivo'  => 'certificados',
            'volver'   => url('/src/pages/certificados.php'),
            'columnas' => ['Código', 'Estudiante', 'DNI', 'Curso', 'Fecha de emisión', 'Estado'],
            'filas'    => array_map(fn(array $c): array => [
                $c['codigo'],
                $c['estudiante'],
                $c['dni'],
                $c['curso'],
                date('d/m/Y', strtotime($c['fecha'])),
                $estados[$c['estado']] ?? $c['estado'],
            ], $filas),
        ];
    }

    return null;
}
