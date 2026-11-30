<?php
/* Menú desplegable de exportación (Excel CSV / PDF imprimible) que conserva los filtros activos de la URL.
   Requiere: $modulo_export = 'estudiantes' | 'cursos' | 'pagos' | 'certificados' */
$params_export = array_filter(
    $_GET,
    fn($v, $k): bool => is_string($v) && $v !== '' && $k !== 'pagina' && $k !== 'modulo',
    ARRAY_FILTER_USE_BOTH
);
$qs_export = http_build_query(['modulo' => $modulo_export] + $params_export);
?>
<details class="export-menu">
    <summary class="btn"><i class="fi fi-rr-download" aria-hidden="true"></i> Exportar reporte (PDF/Excel)</summary>
    <div class="export-dropdown" role="menu">
        <a role="menuitem" href="<?= url('/src/controllers/list/exportar.php') ?>?<?= htmlspecialchars($qs_export) ?>">
            <i class="fi fi-rr-file-spreadsheet" aria-hidden="true"></i> Exportar a Excel (CSV)
        </a>
        <a role="menuitem" href="<?= url('/src/pages/reporte.php') ?>?<?= htmlspecialchars($qs_export) ?>" target="_blank" rel="noopener">
            <i class="fi fi-rr-file-pdf" aria-hidden="true"></i> Exportar a PDF (imprimir)
        </a>
    </div>
</details>
