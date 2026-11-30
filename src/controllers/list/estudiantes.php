<?php
/* Controlador: datos para src/pages/clientes.php (lista filtrada y paginada, totales y mensaje flash).
   Deja definidas: $estados, $filtro, $estudiantes, $conteo, $total, $por_pagina, $pagina, $paginas, $flash, $old */
require_once __DIR__ . '/../../config.php/auth.php';
require_once __DIR__ . '/../../connection/connection.php';
require_once __DIR__ . '/../../models/list/estudiantes.php';

exigir_login();

$estados = ['matriculado' => 'Matriculado', 'pendiente' => 'Pendiente', 'inactivo' => 'Inactivo'];
$por_pagina = 10;

// Filtros de la URL: solo se aceptan textos (un ?estado[]=x no debe romper la página)
$filtro = fn(string $k): string => is_string($_GET[$k] ?? null) ? trim($_GET[$k]) : '';
$fecha = fn(string $k): string => preg_match('/^\d{4}-\d{2}-\d{2}$/', $filtro($k)) ? $filtro($k) : '';
$filtros = [
    'q'      => mb_substr($filtro('q'), 0, 120),
    'estado' => isset($estados[$filtro('estado')]) ? $filtro('estado') : '',
    'desde'  => $fecha('desde'),
    'hasta'  => $fecha('hasta'),
];

$db = db();
$total = estudiantes_contar($db, $filtros);
$paginas = max(1, (int) ceil($total / $por_pagina));
$pagina = min($paginas, max(1, (int) $filtro('pagina')));
$estudiantes = estudiantes_listar($db, $filtros, $por_pagina, ($pagina - 1) * $por_pagina);
$conteo = estudiantes_conteo($db);

$flash = flash_leer();
$old = $flash['old'] ?? null; // datos del formulario que falló, para volver a llenarlo
