<?php
/* Controlador: datos para src/pages/pagos.php (lista filtrada y paginada, totales, opciones de los select y mensaje flash).
   Deja definidas: $estados, $metodos, $filtro, $pagos, $estudiantes, $cursos, $conteo, $total_mes,
   $total, $por_pagina, $pagina, $paginas, $flash, $old */
require_once __DIR__ . '/../../config.php/auth.php';
require_once __DIR__ . '/../../connection/connection.php';
require_once __DIR__ . '/../../models/list/estudiantes.php';
require_once __DIR__ . '/../../models/list/cursos.php';
require_once __DIR__ . '/../../models/list/pagos.php';

exigir_login();

$estados = ['pendiente' => 'Pendiente', 'validado' => 'Validado', 'anulado' => 'Anulado'];
$metodos = ['transferencia' => 'Transferencia', 'yape' => 'Yape', 'plin' => 'Plin', 'tarjeta' => 'Tarjeta', 'efectivo' => 'Efectivo'];
$por_pagina = 10;

// Filtros de la URL: solo se aceptan textos (un ?estado[]=x no debe romper la página)
$filtro = fn(string $k): string => is_string($_GET[$k] ?? null) ? trim($_GET[$k]) : '';
$fecha = fn(string $k): string => preg_match('/^\d{4}-\d{2}-\d{2}$/', $filtro($k)) ? $filtro($k) : '';
$filtros = [
    'q'      => mb_substr($filtro('q'), 0, 120),
    'estado' => isset($estados[$filtro('estado')]) ? $filtro('estado') : '',
    'metodo' => isset($metodos[$filtro('metodo')]) ? $filtro('metodo') : '',
    'curso'  => max(0, (int) $filtro('curso')),
    'desde'  => $fecha('desde'),
    'hasta'  => $fecha('hasta'),
];

$db = db();
$total = pagos_contar($db, $filtros);
$paginas = max(1, (int) ceil($total / $por_pagina));
$pagina = min($paginas, max(1, (int) $filtro('pagina')));
$pagos = pagos_listar($db, $filtros, $por_pagina, ($pagina - 1) * $por_pagina);
$conteo = pagos_conteo($db);
$total_mes = pagos_total_mes($db);
$estudiantes = estudiantes_opciones($db);
$cursos = cursos_opciones($db);

$flash = flash_leer();
$old = $flash['old'] ?? null; // datos del formulario que falló, para volver a llenarlo
