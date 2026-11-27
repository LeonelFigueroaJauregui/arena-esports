<?php
/**
 * Reporte con JOIN entre equipos (entidad fuerte) y partidas (entidad débil).
 * - INNER JOIN: solo equipos que ya jugaron.
 * - LEFT JOIN : todos los equipos, aunque tengan 0 partidas.
 * Calcula victorias, derrotas, empates, % de victorias, premios y última partida.
 */
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';

$tipo   = pick($_GET['tipo'] ?? '', ['inner', 'left']) ?: 'inner';
$juego  = pick($_GET['juego'] ?? '', JUEGOS);
$region = pick($_GET['region'] ?? '', REGIONES);
$page   = max(1, int_param($_GET['page'] ?? 1));
$join   = $tipo === 'left' ? 'LEFT JOIN' : 'INNER JOIN';

$where = [];
$params = [];
if ($juego !== '')  { $where[] = 'e.juego = ?';  $params[] = $juego; }
if ($region !== '') { $where[] = 'e.region = ?'; $params[] = $region; }
$whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

$baseSql = "SELECT e.equipo_id, e.nombre, e.tag, e.juego, e.region,
       COUNT(p.num_partida)                    AS total_partidas,
       COALESCE(SUM(p.resultado = 'victoria'), 0) AS victorias,
       COALESCE(SUM(p.resultado = 'derrota'), 0)  AS derrotas,
       COALESCE(SUM(p.resultado = 'empate'), 0)   AS empates,
       ROUND(100 * SUM(p.resultado = 'victoria') / NULLIF(COUNT(p.num_partida), 0), 1) AS pct_victorias,
       COALESCE(SUM(p.premio_usd), 0)          AS premios_usd,
       MAX(p.fecha_partida)                    AS ultima_partida
FROM equipos e
$join partidas p ON p.equipo_id = e.equipo_id
$whereSql
GROUP BY e.equipo_id, e.nombre, e.tag, e.juego, e.region";

// Total de filas del reporte (para paginar)
$c = db()->prepare("SELECT COUNT(*) FROM ($baseSql) AS r");
$c->execute($params);
$total = (int)$c->fetchColumn();
$pages = max(1, (int)ceil($total / PER_PAGE));
$page = min($page, $pages);
$offset = ($page - 1) * PER_PAGE;

// En orden descendente MySQL/MariaDB dejan los NULL (equipos sin partidas) al final.
$sql = $baseSql . "\nORDER BY pct_victorias DESC, victorias DESC, premios_usd DESC";
$s = db()->prepare($sql . "\nLIMIT " . PER_PAGE . " OFFSET $offset");
$s->execute($params);
$filas = $s->fetchAll();

// Métricas globales del mismo filtro
$g = db()->prepare("SELECT COUNT(DISTINCT e.equipo_id) equipos, COUNT(p.num_partida) partidas,
                           COALESCE(SUM(p.resultado = 'victoria'), 0) victorias, COALESCE(SUM(p.premio_usd), 0) premios
                    FROM equipos e $join partidas p ON p.equipo_id = e.equipo_id $whereSql");
$g->execute($params);
$global = $g->fetch();
$pctGlobal = $global['partidas'] ? round(100 * $global['victorias'] / $global['partidas'], 1) : 0;

$pageTitle = t('reporte.titulo');
require __DIR__ . '/includes/header.php';
?>
<div class="hero mb-4">
    <div>
        <h1 class="display-title mb-1"><i class="bi bi-bar-chart-line-fill me-2"></i><?= e(t('reporte.titulo')) ?></h1>
        <p class="text-body-secondary mb-0"><?= e(t('reporte.subtitulo')) ?></p>
    </div>
</div>

<div class="row g-3 mb-4">
    <?php foreach ([
        ['bi-people', 'stat.equipos', number_format((int)$global['equipos'])],
        ['bi-controller', 'stat.partidas', number_format((int)$global['partidas'])],
        ['bi-percent', 'stat.pct_global', $pctGlobal . '%'],
        ['bi-cash-coin', 'stat.premios', money($global['premios'])],
    ] as [$icon, $label, $val]): ?>
        <div class="col-6 col-lg-3">
            <div class="stat-card"><i class="bi <?= e($icon) ?>"></i>
                <div><div class="stat-value"><?= e($val) ?></div><div class="stat-label"><?= e(t($label)) ?></div></div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<form class="card card-body mb-3 filter-card" method="get" action="reporte_join.php">
    <div class="row g-2 align-items-end">
        <div class="col-12 col-md-4">
            <span class="form-label small d-block"><?= e(t('reporte.tipo')) ?></span>
            <div class="btn-group w-100" role="group">
                <input type="radio" class="btn-check" name="tipo" id="tipoInner" value="inner" <?= $tipo === 'inner' ? 'checked' : '' ?>>
                <label class="btn btn-outline-primary" for="tipoInner">INNER JOIN</label>
                <input type="radio" class="btn-check" name="tipo" id="tipoLeft" value="left" <?= $tipo === 'left' ? 'checked' : '' ?>>
                <label class="btn btn-outline-primary" for="tipoLeft">LEFT JOIN</label>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <label for="juego" class="form-label small"><?= e(t('campo.juego')) ?></label>
            <select class="form-select" id="juego" name="juego">
                <option value=""><?= e(t('filtro.todos')) ?></option>
                <?php foreach (JUEGOS as $j): ?><option value="<?= e($j) ?>" <?= $juego === $j ? 'selected' : '' ?>><?= e($j) ?></option><?php endforeach; ?>
            </select>
        </div>
        <div class="col-6 col-md-3">
            <label for="region" class="form-label small"><?= e(t('campo.region')) ?></label>
            <select class="form-select" id="region" name="region">
                <option value=""><?= e(t('filtro.todas')) ?></option>
                <?php foreach (REGIONES as $r): ?><option value="<?= e($r) ?>" <?= $region === $r ? 'selected' : '' ?>><?= e(t('region.' . $r)) ?></option><?php endforeach; ?>
            </select>
        </div>
        <div class="col-12 col-md-2 d-grid">
            <button class="btn btn-primary" type="submit"><i class="bi bi-play-fill me-1"></i><?= e(t('btn.ejecutar')) ?></button>
        </div>
    </div>
    <div class="form-text mt-2"><i class="bi bi-info-circle me-1"></i><?= e($tipo === 'left' ? t('reporte.ayuda_left') : t('reporte.ayuda_inner')) ?></div>
</form>

<div class="d-flex justify-content-between align-items-center mb-2 small text-body-secondary">
    <span><?= e(t($total === 1 ? 'reporte.fila_uno' : 'reporte.filas', $total)) ?></span>
    <span><?= e(t('pag.pagina', $page, $pages)) ?></span>
</div>

<?php if (!$filas): ?>
    <div class="alert alert-warning d-flex align-items-center gap-2" role="alert"><i class="bi bi-exclamation-triangle-fill"></i><?= e(t('reporte.vacio')) ?></div>
<?php else: ?>
    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle mb-0 report-table">
                <thead>
                <tr>
                    <th><?= e(t('campo.equipo')) ?></th>
                    <th class="d-none d-md-table-cell"><?= e(t('campo.juego')) ?></th>
                    <th class="text-center"><?= e(t('campo.pj')) ?></th>
                    <th class="text-center text-success"><?= e(t('campo.v')) ?></th>
                    <th class="text-center text-danger"><?= e(t('campo.d')) ?></th>
                    <th class="text-center"><?= e(t('campo.e')) ?></th>
                    <th style="min-width:150px"><?= e(t('campo.pct')) ?></th>
                    <th class="text-end d-none d-sm-table-cell"><?= e(t('stat.premios')) ?></th>
                    <th class="d-none d-lg-table-cell"><?= e(t('campo.ultima')) ?></th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($filas as $f): $pct = $f['pct_victorias']; ?>
                    <tr>
                        <td><a class="text-decoration-none" href="entidad_debil.php?equipo=<?= (int)$f['equipo_id'] ?>"><span class="team-tag"><?= e($f['tag']) ?></span><?= e($f['nombre']) ?></a></td>
                        <td class="d-none d-md-table-cell"><span class="game-pill"><?= e($f['juego']) ?></span></td>
                        <td class="text-center fw-semibold"><?= (int)$f['total_partidas'] ?></td>
                        <td class="text-center"><?= (int)$f['victorias'] ?></td>
                        <td class="text-center"><?= (int)$f['derrotas'] ?></td>
                        <td class="text-center"><?= (int)$f['empates'] ?></td>
                        <td>
                            <?php if ($pct === null): ?>
                                <span class="text-body-secondary small"><?= e(t('reporte.sin_partidas')) ?></span>
                            <?php else: ?>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="progress flex-grow-1" role="progressbar" aria-valuenow="<?= e($pct) ?>" aria-valuemin="0" aria-valuemax="100" style="height:8px">
                                        <div class="progress-bar <?= $pct >= 60 ? 'bg-success' : ($pct >= 40 ? 'bg-info' : 'bg-danger') ?>" style="width: <?= e($pct) ?>%"></div>
                                    </div>
                                    <span class="small fw-semibold"><?= e($pct) ?>%</span>
                                </div>
                            <?php endif; ?>
                        </td>
                        <td class="text-end d-none d-sm-table-cell"><?= e(money($f['premios_usd'])) ?></td>
                        <td class="d-none d-lg-table-cell text-nowrap"><?= e(fdate($f['ultima_partida'])) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3"><?= pagination($total, $page, PER_PAGE) ?></div>
<?php endif; ?>

<div class="accordion mt-4" id="sqlAcc">
    <div class="accordion-item">
        <h2 class="accordion-header">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#sqlBody" aria-expanded="false" aria-controls="sqlBody">
                <i class="bi bi-code-slash me-2"></i><?= e(t('reporte.ver_sql')) ?>
            </button>
        </h2>
        <div id="sqlBody" class="accordion-collapse collapse" data-bs-parent="#sqlAcc">
            <div class="accordion-body"><pre class="sql-box mb-0"><code><?= e($sql) ?></code></pre></div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
