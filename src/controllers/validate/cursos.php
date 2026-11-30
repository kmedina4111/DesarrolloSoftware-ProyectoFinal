<?php
/* Validación compartida por los controladores add y update de cursos. */

const CURSOS_MODALIDADES = ['presencial', 'virtual', 'hibrido'];

// Devuelve [datos limpios, mensaje de error o null]. $inscritos > 0 al editar: el cupo no puede bajar de ese número.
function cursos_validar(array $post, int $inscritos = 0): array
{
    $txt = fn(string $k): string => is_string($post[$k] ?? null) ? trim($post[$k]) : '';
    $d = [
        'nombre'      => $txt('nombre'),
        'descripcion' => $txt('descripcion'),
        'modalidad'   => $txt('modalidad'),
        'semanas'     => $txt('semanas'),
        'costo'       => str_replace(',', '.', $txt('costo')),
        'cupo'        => $txt('cupo'),
        'activo'      => (isset($post['activo']) && $post['activo'] !== '0' && $post['activo'] !== '') ? 1 : 0,
    ];

    $semanas = filter_var($d['semanas'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 104]]);
    $cupo = filter_var($d['cupo'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 65535]]);

    $error = match (true) {
        $d['nombre'] === '' || mb_strlen($d['nombre']) > 120 => 'El nombre del curso es obligatorio (máximo 120 caracteres).',
        mb_strlen($d['descripcion']) > 255                   => 'La descripción no puede superar los 255 caracteres.',
        !in_array($d['modalidad'], CURSOS_MODALIDADES, true) => 'Selecciona una modalidad válida.',
        $semanas === false                                   => 'La duración debe ser un número entero entre 1 y 104 semanas.',
        !preg_match('/^\d{1,8}(\.\d{1,2})?$/', $d['costo'])  => 'Escribe un costo válido de 0 a 99 999 999.99 (hasta 2 decimales).',
        $cupo === false                                      => 'El cupo máximo debe ser un número entero mayor o igual a 1.',
        $inscritos > 0 && $cupo < $inscritos                 => "El cupo no puede ser menor que los {$inscritos} inscritos actuales.",
        default => null,
    };

    if (!$error) {
        $d['semanas'] = (int) $semanas;
        $d['costo'] = number_format((float) $d['costo'], 2, '.', '');
        $d['cupo'] = (int) $cupo;
    }

    return [$d, $error];
}

// Convierte el error 1062 (nombre repetido) en un mensaje para el usuario; null si es otro error de PDO.
function cursos_duplicado(PDOException $e): ?string
{
    if (($e->errorInfo[1] ?? null) !== 1062) return null;
    return 'Ya existe un curso con ese nombre.';
}
