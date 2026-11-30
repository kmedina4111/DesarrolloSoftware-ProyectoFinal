<?php
/* Controlador: datos para src/pages/cursos.php (lista filtrada y paginada, totales y mensaje flash).
   Deja definidas: $modalidades, $duraciones, $costos, $estados, $filtro, $cursos, $conteo,
   $total, $por_pagina, $pagina, $paginas, $flash, $old */
require_once __DIR__ . '/../../config.php/auth.php';
require_once __DIR__ . '/../../connection/connection.php';
require_once __DIR__ . '/../../models/list/cursos.php';

exigir_login();

$modalidades = ['presencial' => 'Presencial', 'virtual' => 'Virtual', 'hibrido' => 'Híbrido'];
$duraciones = ['corta' => 'Hasta 6 semanas', 'media' => '7 a 10 semanas', 'larga' => 'Más de 10 semanas'];
$costos = ['bajo' => 'Hasta S/ 300', 'medio' => 'S/ 300 a 500', 'alto' => 'Más de S/ 500'];
$estados = ['activo' => 'Activo', 'inactivo' => 'Inactivo'];
$por_pagina = 10;

// Filtros de la URL: solo se aceptan textos (un ?estado[]=x no debe romper la página)
$filtro = fn(string $k): string => is_string($_GET[$k] ?? null) ? trim($_GET[$k]) : '';
$filtros = [
    'q'         => mb_substr($filtro('q'), 0, 120),
    'modalidad' => isset($modalidades[$filtro('modalidad')]) ? $filtro('modalidad') : '',
    'duracion'  => isset($duraciones[$filtro('duracion')]) ? $filtro('duracion') : '',
    'costo'     => isset($costos[$filtro('costo')]) ? $filtro('costo') : '',
    'estado'    => isset($estados[$filtro('estado')]) ? $filtro('estado') : '',
];

$db = db();
$total = cursos_contar($db, $filtros);
$paginas = max(1, (int) ceil($total / $por_pagina));
$pagina = min($paginas, max(1, (int) $filtro('pagina')));
$cursos = cursos_listar($db, $filtros, $por_pagina, ($pagina - 1) * $por_pagina);
$conteo = cursos_conteo($db);

$flash = flash_leer();
$old = $flash['old'] ?? null; // datos del formulario que falló, para volver a llenarlo
