<?php
/**
 * Listado de equipos (entidad fuerte): búsqueda, filtros, orden y paginación.
 */
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';

$q      = mb_substr(clean($_GET['q'] ?? ''), 0, 60);
$juego  = pick($_GET['juego'] ?? '', JUEGOS);
$region = pick($_GET['region'] ?? '', REGIONES);
$estado = pick($_GET['estado'] ?? '', ESTADOS);
$ordenes = [
    'elo'    => 'e.ranking_elo DESC, e.nombre',
    'nombre' => 'e.nombre ASC',
    'nuevo'  => 'e.fecha_fundacion DESC',
    'presu'  => 'e.presupuesto_usd DESC',
];
$orden = array_key_exists($_GET['orden'] ?? '', $ordenes) ? $_GET['orden'] : 'elo';
$page  = max(1, int_param($_GET['page'] ?? 1));

// WHERE dinámico, siempre con parámetros enlazados
$where = [];
$params = [];
if ($q !== '') {
    $where[] = '(e.nombre LIKE ? OR e.tag LIKE ? OR e.capitan LIKE ? OR e.correo_contacto LIKE ?)';
    $like = '%' . addcslashes($q, '%_\\') . '%';
    array_push($params, $like, $like, $like, $like);
}
if ($juego !== '')  { $where[] = 'e.juego = ?';  $params[] = $juego; }
if ($region !== '') { $where[] = 'e.region = ?'; $params[] = $region; }
if ($estado !== '') { $where[] = 'e.estado = ?'; $params[] = $estado; }
$whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

$stmt = db()->prepare("SELECT COUNT(*) FROM equipos e $whereSql");
$stmt->execute($params);
$total = (int)$stmt->fetchColumn();
$pages = max(1, (int)ceil($total / PER_PAGE));
$page  = min($page, $pages);
$offset = ($page - 1) * PER_PAGE;

$sql = "SELECT e.equipo_id, e.nombre, e.tag, e.juego, e.region, e.capitan, e.num_jugadores,
               e.ranking_elo, e.presupuesto_usd, e.estado, COUNT(p.num_partida) AS partidas
        FROM equipos e
        LEFT JOIN partidas p ON p.equipo_id = e.equipo_id
        $whereSql
        GROUP BY e.equipo_id
        ORDER BY {$ordenes[$orden]}
        LIMIT " . PER_PAGE . " OFFSET $offset";
$stmt = db()->prepare($sql);
$stmt->execute($params);
$equipos = $stmt->fetchAll();

$stats = db()->query("SELECT COUNT(*) total, SUM(estado = 'activo') activos,
                             (SELECT COUNT(*) FROM partidas) partidas, ROUND(AVG(ranking_elo)) elo
                      FROM equipos")->fetch();

$hayFiltros = $q !== '' || $juego !== '' || $region !== '' || $estado !== '';
$pageTitle = t('equipos.titulo');
require __DIR__ . '/includes/header.php';
?>
<div class="hero mb-4">
    <div>
        <h1 class="display-title mb-1"><i class="bi bi-people-fill me-2"></i><?= e(t('equipos.titulo')) ?></h1>
        <p class="text-body-secondary mb-0"><?= e(t('equipos.subtitulo')) ?></p>
    </div>
</div>

<div class="row g-3 mb-4">
    <?php foreach ([
        ['bi-people', 'stat.equipos', $stats['total']],
        ['bi-lightning-charge', 'stat.activos', $stats['activos']],
        ['bi-controller', 'stat.partidas', $stats['partidas']],
        ['bi-graph-up-arrow', 'stat.elo', $stats['elo']],
    ] as [$icon, $label, $val]): ?>
        <div class="col-6 col-lg-3">
            <div class="stat-card">
                <i class="bi <?= e($icon) ?>"></i>
                <div><div class="stat-value"><?= e(number_format((int)$val)) ?></div><div class="stat-label"><?= e(t($label)) ?></div></div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<form class="card card-body mb-3 filter-card" method="get" action="index.php" role="search">
    <div class="row g-2 align-items-end">
        <div class="col-12 col-lg-4">
            <label for="q" class="form-label small"><?= e(t('filtro.buscar')) ?></label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-search"></i></span>
                <input type="search" class="form-control" id="q" name="q" value="<?= e($q) ?>" maxlength="60"
                       placeholder="<?= e(t('filtro.buscar_ph')) ?>">
            </div>
        </div>
        <div class="col-6 col-md-3 col-lg-2">
            <label for="juego" class="form-label small"><?= e(t('campo.juego')) ?></label>
            <select class="form-select" id="juego" name="juego">
                <option value=""><?= e(t('filtro.todos')) ?></option>
                <?php foreach (JUEGOS as $j): ?><option value="<?= e($j) ?>" <?= $juego === $j ? 'selected' : '' ?>><?= e($j) ?></option><?php endforeach; ?>
            </select>
        </div>
        <div class="col-6 col-md-3 col-lg-2">
            <label for="region" class="form-label small"><?= e(t('campo.region')) ?></label>
            <select class="form-select" id="region" name="region">
                <option value=""><?= e(t('filtro.todas')) ?></option>
                <?php foreach (REGIONES as $r): ?><option value="<?= e($r) ?>" <?= $region === $r ? 'selected' : '' ?>><?= e(t('region.' . $r)) ?></option><?php endforeach; ?>
            </select>
        </div>
        <div class="col-6 col-md-3 col-lg-2">
            <label for="estado" class="form-label small"><?= e(t('campo.estado')) ?></label>
            <select class="form-select" id="estado" name="estado">
                <option value=""><?= e(t('filtro.todos')) ?></option>
                <?php foreach (ESTADOS as $s): ?><option value="<?= e($s) ?>" <?= $estado === $s ? 'selected' : '' ?>><?= e(t('enum.' . $s)) ?></option><?php endforeach; ?>
            </select>
        </div>
        <div class="col-6 col-md-3 col-lg-2">
            <label for="orden" class="form-label small"><?= e(t('filtro.orden')) ?></label>
            <select class="form-select" id="orden" name="orden">
                <?php foreach (array_keys($ordenes) as $o): ?><option value="<?= e($o) ?>" <?= $orden === $o ? 'selected' : '' ?>><?= e(t('orden.' . $o)) ?></option><?php endforeach; ?>
            </select>
        </div>
        <div class="col-12 d-flex gap-2 justify-content-end">
            <?php if ($hayFiltros): ?>
                <a href="index.php" class="btn btn-outline-secondary"><i class="bi bi-x-circle me-1"></i><?= e(t('btn.limpiar')) ?></a>
            <?php endif; ?>
            <button class="btn btn-primary" type="submit"><i class="bi bi-funnel me-1"></i><?= e(t('btn.filtrar')) ?></button>
        </div>
    </div>
</form>

<div class="d-flex justify-content-between align-items-center mb-2 small text-body-secondary">
    <span><?= e(t($total === 1 ? 'equipos.resultado_uno' : 'equipos.resultados', $total)) ?></span>
    <span><?= e(t('pag.pagina', $page, $pages)) ?></span>
</div>

<?php if (!$equipos): ?>
    <div class="alert alert-warning d-flex align-items-center gap-2" role="alert">
        <i class="bi bi-exclamation-triangle-fill"></i><?= e(t('equipos.vacio')) ?>
    </div>
<?php else: ?>
    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                <tr>
                    <th><?= e(t('campo.equipo')) ?></th>
                    <th><?= e(t('campo.juego')) ?></th>
                    <th class="d-none d-md-table-cell"><?= e(t('campo.region')) ?></th>
                    <th class="d-none d-lg-table-cell"><?= e(t('campo.capitan')) ?></th>
                    <th class="text-center d-none d-sm-table-cell"><?= e(t('campo.jugadores_corto')) ?></th>
                    <th class="text-end">ELO</th>
                    <th class="text-end d-none d-lg-table-cell"><?= e(t('campo.presupuesto')) ?></th>
                    <th><?= e(t('campo.estado')) ?></th>
                    <th class="text-center"><?= e(t('campo.partidas')) ?></th>
                    <th class="text-end"><?= e(t('campo.acciones')) ?></th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($equipos as $eq): ?>
                    <tr>
                        <td>
                            <span class="team-tag"><?= e($eq['tag']) ?></span>
                            <span class="fw-semibold"><?= e($eq['nombre']) ?></span>
                        </td>
                        <td><span class="game-pill"><?= e($eq['juego']) ?></span></td>
                        <td class="d-none d-md-table-cell"><?= e(t('region.' . $eq['region'])) ?></td>
                        <td class="d-none d-lg-table-cell"><?= e($eq['capitan']) ?></td>
                        <td class="text-center d-none d-sm-table-cell"><?= (int)$eq['num_jugadores'] ?></td>
                        <td class="text-end fw-semibold"><?= (int)$eq['ranking_elo'] ?></td>
                        <td class="text-end d-none d-lg-table-cell"><?= e(money($eq['presupuesto_usd'])) ?></td>
                        <td><?= badge_estado($eq['estado']) ?></td>
                        <td class="text-center"><a class="badge rounded-pill text-bg-info text-decoration-none" href="entidad_debil.php?equipo=<?= (int)$eq['equipo_id'] ?>"><?= (int)$eq['partidas'] ?></a></td>
                        <td class="text-end text-nowrap">
                            <a href="entidad_debil.php?equipo=<?= (int)$eq['equipo_id'] ?>" class="btn btn-sm btn-outline-info" title="<?= e(t('btn.ver_partidas')) ?>" aria-label="<?= e(t('btn.ver_partidas')) ?>"><i class="bi bi-controller"></i></a>
                            <a href="editar.php?id=<?= (int)$eq['equipo_id'] ?>" class="btn btn-sm btn-outline-primary" title="<?= e(t('btn.editar')) ?>" aria-label="<?= e(t('btn.editar')) ?>"><i class="bi bi-pencil-square"></i></a>
                            <button type="button" class="btn btn-sm btn-outline-danger js-delete" title="<?= e(t('btn.eliminar')) ?>" aria-label="<?= e(t('btn.eliminar')) ?>"
                                    data-action="eliminar.php" data-fields='<?= e(json_encode(['id' => (int)$eq['equipo_id']])) ?>'
                                    data-name="<?= e($eq['nombre'] . ' [' . $eq['tag'] . ']') ?>"
                                    data-warn="<?= e((int)$eq['partidas'] > 0 ? t('modal.cascada', (int)$eq['partidas']) : '') ?>">
                                <i class="bi bi-trash3"></i>
                            </button>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3"><?= pagination($total, $page, PER_PAGE) ?></div>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
