<?php
/* Controlador: datos para src/pages/analiticas.php.
   Deja definidas: $periodos, $periodo, $kpis, $ingresos_mensuales, $metodos, $embudo, $cursos, $dist, $modalidades */
require_once __DIR__ . '/../../config.php/auth.php';
require_once __DIR__ . '/../../connection/connection.php';
require_once __DIR__ . '/../../models/list/analiticas.php';

exigir_login();

$periodos = ['3m' => 'Últimos 3 meses', '6m' => 'Últimos 6 meses', 'anio' => 'Este año', 'todo' => 'Histórico'];
$periodo = $_GET['periodo'] ?? '3m';
if (!is_string($periodo) || !isset($periodos[$periodo])) $periodo = '3m';

$modalidades = ['presencial' => 'Presencial', 'virtual' => 'Virtual', 'hibrido' => 'Híbrido'];

$db = db();
$kpis = analiticas_kpis($db, $periodo);
$ingresos_mensuales = analiticas_ingresos_mensuales($db, $periodo);
$metodos = analiticas_por_metodo($db, $periodo);
$embudo = analiticas_embudo($db, $periodo);
$cursos = analiticas_cursos($db, $periodo);
$dist = analiticas_distribucion($db);
