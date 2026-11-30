<?php
require_once __DIR__ . '/../config.php/auth.php';
exigir_login();
// Datos de la página (lista, filtros, totales, opciones, requisitos, flash): ver src/controllers/list/certificados.php
// Los formularios envían a src/controllers/{add,update,delete}/certificados.php y update/matriculas.php.
require __DIR__ . '/../controllers/list/certificados.php';
$opciones = function (array $lista, string $actual): string {
    $html = '';
    foreach ($lista as $k => $v) $html .= '<option value="' . htmlspecialchars((string) $k) . '"' . ((string) $k === $actual ? ' selected' : '') . '>' . htmlspecialchars($v) . '</option>';
    return $html;
};
$lista_cursos = array_column($cursos, 'nombre', 'id');
$hoy = date('Y-m-d');
?>
<!doctype html>
<html lang="es">
<?php $title = 'Certificación'; $styles = ['layout', 'crud', 'certificados']; include __DIR__ . '/../modules/head.php'; ?>
<body class="dashboard">
    <?php include __DIR__ . '/../modules/aurora.php'; ?>

    <div class="shell">
        <?php $active = 'certificados'; include __DIR__ . '/../modules/sidebar.php'; ?>

        <main class="content">
            <?php include __DIR__ . '/../modules/topbar.php'; ?>

            <div class="page-head">
                <div>
                    <h1>Gestión de Certificados</h1>
                    <ul class="counts" aria-label="Resumen de certificados">
                        <li class="badge badge-emitido">Emitidos: <?= $conteo['emitidos'] ?? '—' ?></li>
                        <li class="badge badge-vigente">Vigentes: <?= $conteo['vigente'] ?? '—' ?></li>
                        <li class="badge">Anulados: <?= $conteo['anulado'] ?? '—' ?></li>
                        <li class="muted">Este mes: <?= $conteo['mes'] ?? '—' ?> emitidos</li>
                    </ul>
                </div>
                <div class="page-actions">
                    <?php $modulo_export = 'certificados'; include __DIR__ . '/../modules/export-menu.php'; ?>
                    <button id="nuevo-certificado" type="button" class="btn btn-dark"><i class="fi fi-rr-plus" aria-hidden="true"></i> Emitir certificado</button>
                </div>
            </div>

            <?php if ($flash): $es_error = $flash['tipo'] === 'error'; ?>
                <p class="notice <?= $es_error ? 'notice-error' : '' ?>" role="<?= $es_error ? 'alert' : 'status' ?>">
                    <i class="fi <?= $es_error ? 'fi-rr-exclamation' : 'fi-rr-check-circle' ?>" aria-hidden="true"></i> <?= htmlspecialchars($flash['msg']) ?>
                </p>
            <?php endif; ?>

            <div class="crud">
                <div class="crud-main">
                    <form id="filtros" class="filters" method="get" role="search" aria-label="Filtrar certificados">
                        <div class="filter-search">
                            <i class="fi fi-rr-search" aria-hidden="true"></i>
                            <input type="search" name="q" value="<?= htmlspecialchars($filtro('q')) ?>" placeholder="Buscar por código de validación o DNI" aria-label="Buscar por código de validación o DNI">
                        </div>
                        <select name="curso" aria-label="Curso"><option value="">Curso: Todos</option><?= $opciones($lista_cursos, $filtro('curso')) ?></select>
                        <select name="periodo" aria-label="Periodo de emisión"><option value="">Periodo de emisión</option><?= $opciones($periodos, $filtro('periodo')) ?></select>
                        <select name="estado" aria-label="Estado"><option value="">Estado: Todos</option><?= $opciones($estados, $filtro('estado')) ?></select>
                        <button type="submit" class="btn">Filtrar</button>
                    </form>

                    <section class="card" aria-label="Lista de certificados">
                        <?php if ($certificados): ?>
                            <div class="table-scroll">
                                <table class="table">
                                    <thead>
                                        <tr><th>Código</th><th>Estudiante / DNI</th><th>Curso</th><th>Fecha de emisión</th><th>Estado</th><th>Acciones</th></tr>
                                    </thead>
                                    <tbody id="certificados-tabla">
                                        <?php foreach ($certificados as $c): ?>
                                            <tr data-certificado="<?= htmlspecialchars(json_encode($c)) ?>">
                                                <td class="code"><?= htmlspecialchars($c['codigo']) ?></td>
                                                <td><?= htmlspecialchars($c['estudiante']) ?><span class="sub">DNI <?= htmlspecialchars($c['dni']) ?></span></td>
                                                <td class="muted"><?= htmlspecialchars($c['curso']) ?></td>
                                                <td class="muted"><?= htmlspecialchars(date('d/m/Y', strtotime($c['fecha']))) ?></td>
                                                <td><span class="badge badge-<?= htmlspecialchars($c['estado']) ?>"><?= $estados[$c['estado']] ?? htmlspecialchars($c['estado']) ?></span></td>
                                                <td>
                                                    <div class="row-actions">
                                                        <?php if ($c['estado'] !== 'anulado'): ?>
                                                            <a class="icon-btn" href="<?= url('/src/pages/certificado.php') ?>?id=<?= (int) $c['id'] ?>" target="_blank" rel="noopener" aria-label="Ver o imprimir certificado <?= htmlspecialchars($c['codigo']) ?>"><i class="fi fi-rr-download" aria-hidden="true"></i></a>
                                                        <?php else: ?>
                                                            <button type="button" class="icon-btn" disabled aria-label="Descarga no disponible"><i class="fi fi-rr-download" aria-hidden="true"></i></button>
                                                        <?php endif; ?>
                                                        <button type="button" class="icon-btn" data-accion="regenerar" aria-label="Regenerar certificado <?= htmlspecialchars($c['codigo']) ?>" <?= $c['estado'] === 'anulado' ? 'disabled' : '' ?>><i class="fi fi-rr-refresh" aria-hidden="true"></i></button>
                                                        <button type="button" class="icon-btn" data-accion="anular" aria-label="Anular certificado <?= htmlspecialchars($c['codigo']) ?>" <?= $c['estado'] === 'anulado' ? 'disabled' : '' ?>><i class="fi fi-rr-ban" aria-hidden="true"></i></button>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <p class="empty"><i class="fi fi-rr-diploma" aria-hidden="true"></i> No hay certificados emitidos</p>
                        <?php endif; ?>

                        <?php $unidad = 'certificados'; include __DIR__ . '/../modules/pagination.php'; ?>
                    </section>
                </div>

                <aside class="card side-form" aria-labelledby="certificado-form-title">
                    <h2 id="certificado-form-title">Emitir certificado</h2>
                    <p id="certificado-form-sub" class="muted">Requiere pago validado y curso aprobado</p>

                    <form id="certificado-form" class="form" method="post" action="<?= url('/src/controllers/add/certificados.php') ?>"
                          data-action-editar="<?= url('/src/controllers/update/certificados.php') ?>"
                          data-old="<?= $old ? htmlspecialchars(json_encode($old)) : '' ?>"
                          data-requisitos="<?= htmlspecialchars(json_encode((object) $requisitos)) ?>">
                        <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
                        <input type="hidden" name="id" value="">
                        <input type="hidden" name="accion" value="emitir">

                        <label for="estudiante_id">Estudiante</label>
                        <select id="estudiante_id" name="estudiante_id" required>
                            <option value="">Selecciona un estudiante</option>
                            <?php foreach ($estudiantes as $e): ?><option value="<?= (int) $e['id'] ?>"><?= htmlspecialchars($e['nombre'] . ' - ' . $e['dni']) ?></option><?php endforeach; ?>
                        </select>

                        <ul class="requisitos" aria-live="polite">
                            <li id="req-pago" class="badge">Pago validado: —</li>
                            <li id="req-aprobado" class="badge">Curso aprobado: —</li>
                        </ul>

                        <label for="curso_id">Curso</label>
                        <select id="curso_id" name="curso_id" required>
                            <option value="">Selecciona un curso</option>
                            <?php foreach ($cursos as $c): ?><option value="<?= (int) $c['id'] ?>"><?= htmlspecialchars($c['nombre']) ?></option><?php endforeach; ?>
                        </select>

                        <label for="fecha">Fecha de emisión</label>
                        <input id="fecha" name="fecha" type="date" value="<?= $hoy ?>" max="<?= $hoy ?>" required>

                        <p class="form-label">Código de validación (vista previa aproximada)</p>
                        <div class="code-preview">
                            <strong id="codigo-preview"><?= htmlspecialchars($siguiente_codigo ?? 'SD-AAAA-NNNN') ?></strong>
                            <span class="sub">Aproximado; el código definitivo se asigna al emitir</span>
                        </div>

                        <div class="form-actions">
                            <button type="reset" class="btn">Cancelar</button>
                            <button type="submit" class="btn btn-dark" disabled><span class="btn-label">Emitir certificado</span></button>
                        </div>
                    </form>

                    <form id="aprobar-form" class="aprobar-form" method="post" action="<?= url('/src/controllers/update/matriculas.php') ?>" hidden>
                        <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
                        <input type="hidden" name="estudiante_id" value="">
                        <input type="hidden" name="curso_id" value="">
                        <button type="submit" class="btn aprobar-btn">
                            <i class="fi fi-rr-check-circle" aria-hidden="true"></i> Marcar curso como aprobado
                        </button>
                    </form>
                </aside>
            </div>
        </main>
    </div>

    <dialog id="anular-dialog" class="confirm" aria-labelledby="anular-title">
        <form method="post" action="<?= url('/src/controllers/delete/certificados.php') ?>">
            <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
            <input type="hidden" name="accion" value="anular">
            <input type="hidden" name="id" value="">
            <div class="confirm-head">
                <span class="confirm-icon" aria-hidden="true">!</span>
                <h2 id="anular-title">¿Anular certificado?</h2>
            </div>
            <p id="anular-texto" class="muted"></p>
            <p class="sub">El código dejará de ser válido.</p>
            <div class="form-actions">
                <button type="submit" formmethod="dialog" formnovalidate class="btn">Cancelar</button>
                <button type="submit" class="btn btn-dark">Anular certificado</button>
            </div>
        </form>
    </dialog>

    <script src="<?= url('/assets/js/aurora.js') ?>"></script>
    <script src="<?= url('/assets/js/sidebar.js') ?>"></script>
    <script src="<?= url('/assets/js/certificados.js') ?>"></script>
</body>
</html>
