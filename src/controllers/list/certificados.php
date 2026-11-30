<?php
/* Controlador: datos para src/pages/certificados.php (lista filtrada y paginada, totales, opciones, requisitos y flash).
   Deja definidas: $estados, $periodos, $filtro, $certificados, $estudiantes, $cursos, $requisitos,
   $conteo, $siguiente_codigo, $total, $por_pagina, $pagina, $paginas, $flash, $old */
require_once __DIR__ . '/../../config.php/auth.php';
require_once __DIR__ . '/../../connection/connection.php';
require_once __DIR__ . '/../../models/list/estudiantes.php';
require_once __DIR__ . '/../../models/list/cursos.php';
require_once __DIR__ . '/../../models/list/certificados.php';

exigir_login();

$estados = ['vigente' => 'Vigente', 'regenerado' => 'Regenerado', 'anulado' => 'Anulado'];
$periodos = ['mes' => 'Este mes', 'trimestre' => 'Últimos 3 meses', 'anio' => 'Este año'];
$por_pagina = 10;

// Filtros de la URL: solo se aceptan textos (un ?estado[]=x no debe romper la página)
$filtro = fn(string $k): string => is_string($_GET[$k] ?? null) ? trim($_GET[$k]) : '';
$filtros = [
    'q'       => mb_substr($filtro('q'), 0, 120),
    'curso'   => max(0, (int) $filtro('curso')),
    'periodo' => isset($periodos[$filtro('periodo')]) ? $filtro('periodo') : '',
    'estado'  => isset($estados[$filtro('estado')]) ? $filtro('estado') : '',
];

$db = db();
$total = certificados_contar($db, $filtros);
$paginas = max(1, (int) ceil($total / $por_pagina));
$pagina = min($paginas, max(1, (int) $filtro('pagina')));
$certificados = certificados_listar($db, $filtros, $por_pagina, ($pagina - 1) * $por_pagina);
$conteo = certificados_conteo($db);
$estudiantes = estudiantes_opciones($db);
$cursos = cursos_opciones($db);
$requisitos = certificados_requisitos_mapa($db);
$siguiente_codigo = certificados_siguiente_codigo($db);

$flash = flash_leer();
$old = $flash['old'] ?? null; // datos del formulario que falló o del par recién aprobado
