<?php
/* Validación compartida por los controladores add y update de pagos, y manejo del archivo de comprobante.
   Requiere los modelos list/estudiantes.php y list/cursos.php. */

const PAGOS_METODOS = ['transferencia', 'yape', 'plin', 'tarjeta', 'efectivo'];
// Fuera del alcance web (storage/.htaccess lo bloquea): los archivos solo se sirven con src/controllers/list/comprobante.php
const PAGOS_COMPROBANTES_DIR = __DIR__ . '/../../../storage/comprobantes';
const PAGOS_COMPROBANTE_MAX = 5 * 1024 * 1024;
const PAGOS_COMPROBANTE_TIPOS = ['application/pdf' => 'pdf', 'image/jpeg' => 'jpg', 'image/png' => 'png'];

// Devuelve [datos limpios, mensaje de error o null]. $actual = pago que se edita (null al registrar):
// un estudiante inactivo o un curso desactivado solo se aceptan si el pago ya los tenía.
function pagos_validar_datos(PDO $db, array $post, ?array $actual = null): array
{
    $txt = fn(string $k): string => is_string($post[$k] ?? null) ? trim($post[$k]) : '';
    $id = fn(string $k): int => (int) filter_var($txt($k), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'default' => 0]]);
    $d = [
        'estudiante_id' => $id('estudiante_id'),
        'curso_id'      => $id('curso_id'),
        'monto'         => str_replace(',', '.', $txt('monto')),
        'metodo'        => $txt('metodo'),
        'fecha'         => $txt('fecha'),
        'comprobante'   => null,
    ];

    $est = $d['estudiante_id'] ? estudiantes_buscar($db, $d['estudiante_id']) : null;
    $curso = $d['curso_id'] ? cursos_buscar($db, $d['curso_id']) : null;
    $fecha = DateTime::createFromFormat('!Y-m-d', $d['fecha']);
    $cambia = fn(string $k): bool => !$actual || (int) $actual[$k] !== $d[$k];

    $error = match (true) {
        !$est                                                  => 'Selecciona un estudiante.',
        $est['estado'] === 'inactivo' && $cambia('estudiante_id') => "{$est['nombre']} está dado de baja (inactivo).",
        !$curso                                                => 'Selecciona un curso.',
        !$curso['activo'] && $cambia('curso_id')               => "El curso {$curso['nombre']} está desactivado.",
        !preg_match('/^\d{1,8}(\.\d{1,2})?$/', $d['monto']) || (float) $d['monto'] <= 0 => 'Escribe un monto válido mayor que 0 (hasta 2 decimales).',
        !in_array($d['metodo'], PAGOS_METODOS, true)           => 'Selecciona un método de pago.',
        !$fecha || $fecha->format('Y-m-d') !== $d['fecha']     => 'Escribe una fecha válida.',
        $d['fecha'] > date('Y-m-d')                            => 'La fecha del pago no puede ser futura.',
        default => null,
    };
    if (!$error) $d['monto'] = number_format((float) $d['monto'], 2, '.', '');
    return [$d, $error];
}

// Guarda el comprobante subido (opcional) con un nombre aleatorio. Devuelve [nombre de archivo o null si no se subió, error o null].
function pagos_comprobante_subir(?array $file): array
{
    $err = $file['error'] ?? UPLOAD_ERR_NO_FILE;
    if ($err === UPLOAD_ERR_NO_FILE) return [null, null];
    if ($err === UPLOAD_ERR_INI_SIZE || $err === UPLOAD_ERR_FORM_SIZE || ($err === UPLOAD_ERR_OK && $file['size'] > PAGOS_COMPROBANTE_MAX)) {
        return [null, 'El comprobante no puede pesar más de 5 MB.'];
    }
    if ($err !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) return [null, 'No se pudo subir el comprobante. Vuelve a intentarlo.'];

    // El tipo se decide por el contenido real del archivo, no por su extensión ni por lo que diga el navegador
    $ext = PAGOS_COMPROBANTE_TIPOS[(new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name'])] ?? null;
    if (!$ext) return [null, 'El comprobante debe ser un PDF, JPG o PNG.'];

    if (!is_dir(PAGOS_COMPROBANTES_DIR)) mkdir(PAGOS_COMPROBANTES_DIR, 0775, true);
    $nombre = 'comprobante-' . bin2hex(random_bytes(12)) . '.' . $ext;
    if (!move_uploaded_file($file['tmp_name'], PAGOS_COMPROBANTES_DIR . '/' . $nombre)) {
        return [null, 'No se pudo guardar el comprobante. Vuelve a intentarlo.'];
    }
    return [$nombre, null];
}

function pagos_comprobante_borrar(?string $nombre): void
{
    if ($nombre && preg_match('/^comprobante-[0-9a-f]{24}\.(pdf|jpg|png)$/', $nombre)) @unlink(PAGOS_COMPROBANTES_DIR . '/' . $nombre);
}

// Campos del formulario que se devuelven tras un error para no perder lo escrito (el archivo no se puede devolver)
function pagos_old(array $d, array $extra = []): array
{
    return $extra + array_intersect_key($d, array_flip(['estudiante_id', 'curso_id', 'monto', 'metodo', 'fecha']));
}
