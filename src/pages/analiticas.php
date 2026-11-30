<?php
require_once __DIR__ . '/../config.php/auth.php';
exigir_login();
// Datos analíticos: ver src/controllers/list/analiticas.php
require __DIR__ . '/../controllers/list/analiticas.php';
?>
<!doctype html>
<html lang="es">
<?php $title = 'Analíticas'; $styles = ['layout', 'overview', 'analiticas']; include __DIR__ . '/../modules/head.php'; ?>
<body class="dashboard">
    <?php include __DIR__ . '/../modules/aurora.php'; ?>

    <div class="shell">
        <?php $active = 'analiticas'; include __DIR__ . '/../modules/sidebar.php'; ?>

        <main class="content">
            <?php include __DIR__ . '/../modules/topbar.php'; ?>

            <div class="page-head">
                <h1>Analíticas</h1>
                <nav class="tabs" aria-label="Periodo">
                    <?php foreach ($periodos as $key => $label): ?>
                        <a href="?periodo=<?= $key ?>" <?= $key === $periodo ? 'aria-current="true"' : '' ?>><?= $label ?></a>
                    <?php endforeach; ?>
                </nav>
                <div class="page-actions">
                    <button id="btn-imprimir-analiticas" type="button" class="btn">
                        <i class="fi fi-rr-print" aria-hidden="true"></i> Imprimir / PDF
                    </button>
                </div>
            </div>

            <section class="stats" aria-label="Indicadores clave">
                <?php foreach ($kpis as [$label, $icon, $value, $note]): ?>
                    <article class="stat">
                        <span class="stat-icon" aria-hidden="true"><i class="fi <?= $icon ?>"></i></span>
                        <p class="stat-label"><?= $label ?></p>
                        <p class="stat-value"><?= htmlspecialchars($value) ?></p>
                        <p class="stat-note"><?= htmlspecialchars($note) ?></p>
                    </article>
                <?php endforeach; ?>
            </section>

            <div class="analytics-grid">
                <section class="panel panel-wide" aria-label="Ingresos mensuales">
                    <div class="panel-head">
                        <h2>Ingresos validados por mes</h2>
                        <span class="muted">Pagos confirmados en soles (S/)</span>
                    </div>
                    <?php if ($ingresos_mensuales): ?>
                        <div class="chart-wrap">
                            <canvas id="chart-ingresos" data-series="<?= htmlspecialchars(json_encode($ingresos_mensuales)) ?>" aria-label="Gráfico de ingresos mensuales" role="img"></canvas>
                        </div>
                    <?php else: ?>
                        <p class="empty"><i class="fi fi-rr-chart-histogram" aria-hidden="true"></i> No hay pagos validados en este periodo</p>
                    <?php endif; ?>
                </section>

                <section class="panel" aria-label="Ingresos por método de pago">
                    <div class="panel-head">
                        <h2>Métodos de pago</h2>
                        <a href="<?= url('/src/pages/pagos.php') ?>?estado=validado">Ver pagos</a>
                    </div>
                    <?php if ($metodos): ?>
                        <ul class="metric-list">
                            <?php foreach ($metodos as $m): ?>
                                <li>
                                    <div class="metric-row">
                                        <span><?= htmlspecialchars($m['metodo']) ?> <span class="muted">(<?= (int) $m['n'] ?>)</span></span>
                                        <strong>S/ <?= number_format($m['total'], 2) ?> · <?= (int) $m['pct'] ?>%</strong>
                                    </div>
                                    <progress value="<?= (int) $m['pct'] ?>" max="100" aria-label="<?= htmlspecialchars($m['metodo']) ?>"></progress>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php else: ?>
                        <p class="empty"><i class="fi fi-rr-credit-card" aria-hidden="true"></i> Sin pagos validados</p>
                    <?php endif; ?>
                </section>

                <section class="panel" aria-label="Embudo académico">
                    <div class="panel-head">
                        <h2>Embudo académico</h2>
                        <span class="muted">Conversión del periodo</span>
                    </div>
                    <ul class="metric-list metric-funnel">
                        <?php foreach ($embudo as $e): ?>
                            <li>
                                <div class="metric-row">
                                    <span><?= htmlspecialchars($e['etapa']) ?></span>
                                    <strong><?= (int) $e['valor'] ?></strong>
                                </div>
                                <progress value="<?= (int) $e['pct'] ?>" max="100" aria-label="<?= htmlspecialchars($e['etapa']) ?>"></progress>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </section>

                <section class="panel" aria-label="Distribución general">
                    <div class="panel-head">
                        <h2>Distribución general</h2>
                    </div>
                    <div class="dist-cols">
                        <div>
                            <p class="dist-title">Estudiantes por estado</p>
                            <ul class="metric-list">
                                <?php foreach ($dist['estudiantes'] as $d): ?>
                                    <li>
                                        <div class="metric-row">
                                            <span><?= htmlspecialchars($d['etiqueta']) ?></span>
                                            <strong><?= (int) $d['n'] ?> (<?= (int) $d['pct'] ?>%)</strong>
                                        </div>
                                        <progress value="<?= (int) $d['pct'] ?>" max="100" aria-label="<?= htmlspecialchars($d['etiqueta']) ?>"></progress>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                        <div>
                            <p class="dist-title">Cursos activos por modalidad</p>
                            <ul class="metric-list">
                                <?php foreach ($dist['modalidades'] as $d): ?>
                                    <li>
                                        <div class="metric-row">
                                            <span><?= htmlspecialchars($d['etiqueta']) ?></span>
                                            <strong><?= (int) $d['n'] ?> (<?= (int) $d['pct'] ?>%)</strong>
                                        </div>
                                        <progress value="<?= (int) $d['pct'] ?>" max="100" aria-label="<?= htmlspecialchars($d['etiqueta']) ?>"></progress>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                </section>

                <section class="panel panel-full" aria-label="Rendimiento por curso">
                    <div class="panel-head">
                        <h2>Rendimiento por curso</h2>
                        <a href="<?= url('/src/pages/cursos.php') ?>">Gestionar cursos</a>
                    </div>
                    <?php if ($cursos): ?>
                        <div class="table-scroll">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Curso</th>
                                        <th>Modalidad</th>
                                        <th>Inscritos / Cupo</th>
                                        <th>Aprobados</th>
                                        <th>Ingresos validados</th>
                                        <th>Estado</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($cursos as $c): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($c['nombre']) ?></td>
                                            <td class="muted"><?= htmlspecialchars($modalidades[$c['modalidad']] ?? $c['modalidad']) ?></td>
                                            <td>
                                                <div class="inline-bar">
                                                    <span><?= (int) $c['inscritos'] ?> / <?= (int) $c['cupo'] ?></span>
                                                    <progress value="<?= (int) $c['inscritos'] ?>" max="<?= max(1, (int) $c['cupo']) ?>" aria-label="Cupo ocupado"></progress>
                                                </div>
                                            </td>
                                            <td class="muted"><?= (int) $c['aprobados'] ?></td>
                                            <td><strong>S/ <?= number_format((float) $c['ingresos'], 2) ?></strong></td>
                                            <td><span class="badge <?= $c['activo'] ? 'badge-validado' : '' ?>"><?= $c['activo'] ? 'Activo' : 'Inactivo' ?></span></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <p class="empty"><i class="fi fi-rr-book-alt" aria-hidden="true"></i> Aún no hay cursos registrados</p>
                    <?php endif; ?>
                </section>
            </div>
        </main>
    </div>

    <script src="<?= url('/assets/js/aurora.js') ?>"></script>
    <script src="<?= url('/assets/js/sidebar.js') ?>"></script>
    <script src="<?= url('/assets/js/analiticas.js') ?>"></script>
</body>
</html>
