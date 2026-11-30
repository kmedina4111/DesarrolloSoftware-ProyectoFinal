<?php
/* Validación compartida por los controladores add y update de certificados.
   Requiere los modelos list/estudiantes.php, list/cursos.php y list/certificados.php. */

function certificados_validar_fecha(string $fecha): ?string
{
    $dt = DateTime::createFromFormat('!Y-m-d', $fecha);
    if (!$dt || $dt->format('Y-m-d') !== $fecha) return 'Escribe una fecha de emisión válida.';
    if ($fecha > date('Y-m-d')) return 'La fecha de emisión no puede ser futura.';
    return null;
}

// Devuelve [datos limpios, mensaje de error o null] para emitir un certificado nuevo.
function certificados_validar_emision(PDO $db, array $post): array
{
    $txt = fn(string $k): string => is_string($post[$k] ?? null) ? trim($post[$k]) : '';
    $id = fn(string $k): int => (int) filter_var($txt($k), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'default' => 0]]);
    $d = [
        'estudiante_id' => $id('estudiante_id'),
        'curso_id'      => $id('curso_id'),
        'fecha'         => $txt('fecha'),
    ];

    $est = $d['estudiante_id'] ? estudiantes_buscar($db, $d['estudiante_id']) : null;
    $curso = $d['curso_id'] ? cursos_buscar($db, $d['curso_id']) : null;
    $err_fecha = certificados_validar_fecha($d['fecha']);

    if (!$est) return [$d, 'Selecciona un estudiante válido.'];
    if (!$curso) return [$d, 'Selecciona un curso válido.'];
    if ($err_fecha) return [$d, $err_fecha];

    $req = certificados_requisitos_par($db, $d['estudiante_id'], $d['curso_id']);
    if (!$req['pago']) return [$d, 'No se puede emitir: el estudiante no tiene un pago validado para este curso.'];
    if (!$req['aprobado']) return [$d, 'No se puede emitir: el curso aún no está marcado como aprobado.'];
    if (certificados_activo_existe($db, $d['estudiante_id'], $d['curso_id'])) {
        return [$d, 'Ya existe un certificado vigente para este estudiante y curso.'];
    }

    return [$d, null];
}
