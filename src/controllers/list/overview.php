<?php
/* Controlador: datos para src/pages/overview.php (tarjetas KPI, pagos pendientes, actividad reciente y cursos).
   Deja definidas: $periodos, $periodo, $stats, $pagos_pendientes, $actividad, $cursos */
require_once __DIR__ . '/../../config.php/auth.php';
require_once __DIR__ . '/../../connection/connection.php';
require_once __DIR__ . '/../../models/list/overview.php';

exigir_login();

$periodos = ['mes' => 'Este mes', 'hoy' => 'Hoy', 'semana' => 'Semana', 'anio' => 'Año'];
$periodo = $_GET['periodo'] ?? 'mes';
if (!is_string($periodo) || !isset($periodos[$periodo])) $periodo = 'mes';

$db = db();
$stats = overview_resumen($db, $periodo);
$pagos_pendientes = overview_pagos_pendientes($db, 5);
$actividad = overview_actividad($db, 6);
$cursos = overview_cursos($db, 5);
