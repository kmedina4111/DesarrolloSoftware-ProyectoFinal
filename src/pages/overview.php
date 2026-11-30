<?php
require_once __DIR__ . '/../config.php/auth.php';
exigir_login();
// Datos del dashboard: ver src/controllers/list/overview.php
require __DIR__ . '/../controllers/list/overview.php';
?>
<!doctype html>
<html lang="es">
<?php $title = 'Dashboard'; $styles = ['layout', 'overview']; include __DIR__ . '/../modules/head.php'; ?>
<body class="dashboard">
    <?php include __DIR__ . '/../modules/aurora.php'; ?>

    <div class="shell">
        <?php $active = 'dashboard'; include __DIR__ . '/../modules/sidebar.php'; ?>

        <main class="content">
            <?php include __DIR__ . '/../modules/topbar.php'; ?>

            <div class="page-head">
                <h1>Dashboard</h1>
                <nav class="tabs" aria-label="Periodo">
                    <?php foreach ($periodos as $key => $label): ?>
                        <a href="?periodo=<?= $key ?>" <?= $key === $periodo ? 'aria-current="true"' : '' ?>><?= $label ?></a>
                    <?php endforeach; ?>
                </nav>
                <div class="page-actions">
                    <button type="button" class="btn"><i class="fi fi-rr-filter" aria-hidden="true"></i> Filtro</button>
                    <a class="btn btn-dark" href="<?= url('/src/pages/pagos.php') ?>"><i class="fi fi-rr-plus" aria-hidden="true"></i> Registrar pago</a>
                </div>
            </div>

            <section class="stats" aria-label="Resumen">
                <?php foreach ($stats as [$label, $icon, $value, $note]): ?>
                    <article class="stat">
                        <span class="stat-icon" aria-hidden="true"><i class="fi <?= $icon ?>"></i></span>
                        <p class="stat-label"><?= $label ?></p>
                        <p class="stat-value"><?= $value === null ? '—' : htmlspecialchars($value) ?></p>
                        <?php if ($note): ?><p class="stat-note"><?= htmlspecialchars($note) ?></p><?php endif; ?>
                    </article>
                <?php endforeach; ?>
            </section>

            <div class="panels">
                <section class="panel">
                    <div class="panel-head">
                        <h2>Pagos por validar</h2>
                        <a href="<?= url('/src/pages/pagos.php') ?>?estado=pendiente">Ver todos</a>
                    </div>
                    <?php if ($pagos_pendientes): ?>
                        <table class="table">
                            <thead><tr><th>Cliente</th><th>Curso</th><th>Monto</th><th>Estado</th></tr></thead>
                            <tbody>
                                <?php foreach ($pagos_pendientes as $p): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($p['cliente']) ?></td>
                                        <td class="muted"><?= htmlspecialchars($p['curso']) ?></td>
                                        <td>S/ <?= number_format((float) $p['monto'], 2) ?></td>
                                        <td><span class="badge badge-pendiente">Pendiente</span></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <p class="empty"><i class="fi fi-rr-credit-card" aria-hidden="true"></i> No hay pagos por validar</p>
                    <?php endif; ?>
                </section>

                <section class="panel">
                    <div class="panel-head">
                        <h2>Actividad reciente</h2>
                    </div>
                    <?php if ($actividad): ?>
                        <ul class="activity">
                            <?php foreach ($actividad as $a): ?>
                                <li data-tipo="<?= htmlspecialchars($a['tipo']) ?>">
                                    <p><?= htmlspecialchars($a['texto']) ?></p>
                                    <p class="muted"><?= htmlspecialchars($a['hace']) ?></p>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php else: ?>
                        <p class="empty"><i class="fi fi-rr-time-past" aria-hidden="true"></i> Sin actividad reciente</p>
                    <?php endif; ?>
                </section>

                <section class="panel">
                    <div class="panel-head">
                        <h2>Estado de cursos</h2>
                        <a href="<?= url('/src/pages/cursos.php') ?>">Ver cursos</a>
                    </div>
                    <?php if ($cursos): ?>
                        <ul class="courses">
                            <?php foreach ($cursos as $c): ?>
                                <li>
                                    <span><?= htmlspecialchars($c['nombre']) ?></span>
                                    <progress value="<?= (int) $c['inscritos'] ?>" max="<?= max(1, (int) $c['cupo']) ?>" aria-label="Inscritos en <?= htmlspecialchars($c['nombre']) ?>"></progress>
                                    <span class="muted"><?= (int) $c['inscritos'] ?> inscritos</span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php else: ?>
                        <p class="empty"><i class="fi fi-rr-book-alt" aria-hidden="true"></i> Aún no hay cursos registrados</p>
                    <?php endif; ?>
                </section>

                <section class="panel">
                    <div class="panel-head">
                        <h2>Accesos rápidos</h2>
                    </div>
                    <nav class="quick" aria-label="Accesos rápidos">
                        <a href="<?= url('/src/pages/clientes.php') ?>"><i class="fi fi-rr-user-add" aria-hidden="true"></i> Nuevo estudiante</a>
                        <a href="<?= url('/src/pages/pagos.php') ?>"><i class="fi fi-rr-credit-card" aria-hidden="true"></i> Registrar pago</a>
                        <a href="<?= url('/src/pages/cursos.php') ?>"><i class="fi fi-rr-book-alt" aria-hidden="true"></i> Crear curso</a>
                        <a href="<?= url('/src/pages/certificados.php') ?>"><i class="fi fi-rr-diploma" aria-hidden="true"></i> Emitir certificado</a>
                    </nav>
                </section>
            </div>
        </main>
    </div>

    <script src="<?= url('/assets/js/aurora.js') ?>"></script>
    <script src="<?= url('/assets/js/sidebar.js') ?>"></script>
</body>
</html>
