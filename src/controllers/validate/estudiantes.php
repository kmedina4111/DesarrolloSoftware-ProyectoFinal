<?php
/* Validación compartida por los controladores add y update de estudiantes (mismas reglas que el formulario) */

const ESTUDIANTES_ESTADOS = ['matriculado', 'pendiente', 'inactivo'];

// Devuelve [datos limpios, mensaje de error o null]
function estudiantes_validar(array $post): array
{
    $txt = fn(string $k): string => is_string($post[$k] ?? null) ? trim($post[$k]) : '';
    $d = [
        'nombre'  => preg_replace('/\s+/u', ' ', $txt('nombre')),
        'dni'     => $txt('dni'),
        'correo'  => mb_strtolower($txt('correo')),
        'celular' => preg_replace('/\s+/', '', $txt('celular')),
        'estado'  => array_key_exists('estado', $post) ? $txt('estado') : 'pendiente',
    ];

    $error = match (true) {
        $d['nombre'] === '' || mb_strlen($d['nombre']) > 120          => 'Escribe los nombres completos (máximo 120 caracteres).',
        !preg_match('/^\d{8}$/', $d['dni'])                            => 'El DNI debe tener 8 dígitos.',
        !filter_var($d['correo'], FILTER_VALIDATE_EMAIL) || strlen($d['correo']) > 120 => 'Escribe un correo electrónico válido.',
        !preg_match('/^9\d{8}$/', $d['celular'])                       => 'El celular debe tener 9 dígitos y empezar con 9.',
        !in_array($d['estado'], ESTUDIANTES_ESTADOS, true)             => 'Selecciona un estado de matrícula válido.',
        default => null,
    };
    return [$d, $error];
}

// Mensaje para un DNI o correo repetido (error 1062 de MySQL)
function estudiantes_duplicado(PDOException $e): ?string
{
    if (($e->errorInfo[1] ?? null) !== 1062) return null;
    return str_contains($e->getMessage(), 'uq_estudiantes_dni')
        ? 'Ya existe un estudiante con ese DNI.'
        : 'Ya existe un estudiante con ese correo.';
}
