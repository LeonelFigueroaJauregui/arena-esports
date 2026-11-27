<?php
/**
 * CRUD de partidas (entidad débil).
 * Su llave primaria es (equipo_id, num_partida): no existe una partida sin su equipo.
 *
 *  GET  entidad_debil.php                         → todas las partidas (búsqueda, filtros, paginación)
 *  GET  entidad_debil.php?equipo=ID               → partidas de un equipo
 *  GET  entidad_debil.php?accion=nueva&equipo=ID  → formulario de alta
 *  GET  entidad_debil.php?accion=editar&equipo=ID&num=N → formulario de edición
 *  POST accion=nueva | editar | eliminar          → guardar cambios (con token CSRF)
 */
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';

$accion   = pick($_GET['accion'] ?? ($_POST['accion'] ?? ''), ['nueva', 'editar', 'eliminar']);
$equipoId = int_param($_GET['equipo'] ?? ($_POST['equipo'] ?? 0));
$num      = int_param($_GET['num'] ?? ($_POST['num'] ?? 0));

function cargar_equipo(int $id): ?array
{
    $s = db()->prepare('SELECT equipo_id, nombre, tag, juego, region, estado, ranking_elo FROM equipos WHERE equipo_id = ?');
    $s->execute([$id]);
    return $s->fetch() ?: null;
}

function cargar_partida(int $eq, int $num): ?array
{
    $s = db()->prepare('SELECT * FROM partidas WHERE equipo_id = ? AND num_partida = ?');
    $s->execute([$eq, $num]);
    return $s->fetch() ?: null;
}

$equipo = $equipoId ? cargar_equipo($equipoId) : null;
if ($equipoId && !$equipo) {
    flash('warning', 'msg.no_encontrado');
    redirect('entidad_debil.php');
}
$volverEquipo = 'entidad_debil.php?equipo=' . $equipoId;

// ------------------------------------------------------------------ POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_require($equipo ? $volverEquipo : 'entidad_debil.php');
    if (!$equipo) {
        flash('warning', 'msg.no_encontrado');
        redirect('entidad_debil.php');
    }

    if ($accion === 'eliminar') {
        $del = db()->prepare('DELETE FROM partidas WHERE equipo_id = ? AND num_partida = ?');
        $del->execute([$equipoId, $num]);
        $del->rowCount()
            ? flash('success', 'msg.partida_eliminada', [$num, $equipo['nombre']])
            : flash('warning', 'msg.no_encontrado');
        $back = (string)($_POST['back'] ?? '');
        redirect(preg_match('~^entidad_debil\.php(\?[^\s]*)?$~', $back) ? $back : $volverEquipo);
    }

    [$data, $errors] = validate_partida($_POST);
    if (!$errors && $accion === 'nueva') {
        // El número de partida se calcula dentro de una transacción para que
        // dos altas simultáneas no tomen el mismo número.
        $pdo = db();
        $pdo->beginTransaction();
        $s = $pdo->prepare('SELECT COALESCE(MAX(num_partida), 0) + 1 FROM partidas WHERE equipo_id = ? FOR UPDATE');
        $s->execute([$equipoId]);
        $nuevo = (int)$s->fetchColumn();
        $ins = $pdo->prepare(
            'INSERT INTO partidas (equipo_id, num_partida, torneo, rival, fecha_partida, resultado,
                                   puntos_favor, puntos_contra, duracion_min, premio_usd, notas)
             VALUES (:equipo_id, :num_partida, :torneo, :rival, :fecha_partida, :resultado,
                     :puntos_favor, :puntos_contra, :duracion_min, :premio_usd, :notas)'
        );
        $ins->execute($data + ['equipo_id' => $equipoId, 'num_partida' => $nuevo]);
        $pdo->commit();
        flash('success', 'msg.partida_creada', [$nuevo, $equipo['nombre']]);
        redirect($volverEquipo);
    }
    if (!$errors && $accion === 'editar') {
        if (!cargar_partida($equipoId, $num)) {
            flash('warning', 'msg.no_encontrado');
            redirect($volverEquipo);
        }
        $up = db()->prepare(
            'UPDATE partidas SET torneo = :torneo, rival = :rival, fecha_partida = :fecha_partida, resultado = :resultado,
                    puntos_favor = :puntos_favor, puntos_contra = :puntos_contra, duracion_min = :duracion_min,
                    premio_usd = :premio_usd, notas = :notas
             WHERE equipo_id = :equipo_id AND num_partida = :num_partida'
        );
        $up->execute($data + ['equipo_id' => $equipoId, 'num_partida' => $num]);
        flash($up->rowCount() ? 'success' : 'info', $up->rowCount() ? 'msg.partida_actualizada' : 'msg.sin_cambios', [$num, $equipo['nombre']]);
        redirect($volverEquipo);
    }
    flash('danger', 'msg.revisa_form');
    // Sigue abajo para volver a mostrar el formulario con los errores.
}

// ------------------------------------------------------------------ Formulario
if (in_array($accion, ['nueva', 'editar'], true) && $equipo) {
    if (!isset($data)) {
        if ($accion === 'editar') {
            $data = cargar_partida($equipoId, $num);
            if (!$data) {
                flash('warning', 'msg.no_encontrado');
                redirect($volverEquipo);
            }
        } else {
            $data = ['fecha_partida' => date('Y-m-d'), 'puntos_favor' => 0, 'puntos_contra' => 0, 'duracion_min' => 30, 'premio_usd' => '0.00'];
        }
        $errors = [];
    }
    $v = fn(string $k) => e($data[$k] ?? '');
    $inv = fn(string $k) => isset($errors[$k]) ? ' is-invalid' : '';
    $fb = fn(string $k, string $hint) => '<div class="invalid-feedback">' . e($errors[$k] ?? $hint) . '</div>';
    $titulo = $accion === 'nueva' ? t('partidas.nueva') : t('partidas.editar', $num);
    $pageTitle = $titulo;
    require __DIR__ . '/includes/header.php';
    ?>
    <nav aria-label="breadcrumb"><ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="entidad_debil.php"><?= e(t('nav.partidas')) ?></a></li>
        <li class="breadcrumb-item"><a href="<?= e($volverEquipo) ?>"><?= e($equipo['nombre']) ?></a></li>
        <li class="breadcrumb-item active" aria-current="page"><?= e($titulo) ?></li>
    </ol></nav>
    <h1 class="display-title mb-1"><i class="bi bi-controller me-2"></i><?= e($titulo) ?></h1>
    <p class="text-body-secondary mb-3"><span class="team-tag"><?= e($equipo['tag']) ?></span><?= e($equipo['nombre']) ?> · <?= e($equipo['juego']) ?></p>

    <form method="post" action="entidad_debil.php" class="needs-validation" novalidate>
        <?= csrf_field() ?>
        <input type="hidden" name="accion" value="<?= e($accion) ?>">
        <input type="hidden" name="equipo" value="<?= (int)$equipoId ?>">
        <input type="hidden" name="num" value="<?= (int)$num ?>">
        <div class="card shadow-sm mb-3"><div class="card-body row g-3">
            <div class="col-md-6">
                <label for="torneo" class="form-label"><?= e(t('campo.torneo')) ?> <span class="text-danger">*</span></label>
                <input type="text" class="form-control<?= $inv('torneo') ?>" id="torneo" name="torneo" value="<?= $v('torneo') ?>" required minlength="3" maxlength="80" placeholder="<?= e(t('ph.torneo')) ?>">
                <?= $fb('torneo', t('val.torneo')) ?>
            </div>
            <div class="col-md-6">
                <label for="rival" class="form-label"><?= e(t('campo.rival')) ?> <span class="text-danger">*</span></label>
                <input type="text" class="form-control<?= $inv('rival') ?>" id="rival" name="rival" value="<?= $v('rival') ?>" required minlength="2" maxlength="60" placeholder="<?= e(t('ph.rival')) ?>">
                <?= $fb('rival', t('val.rival')) ?>
            </div>
            <div class="col-md-4">
                <label for="fecha_partida" class="form-label"><?= e(t('campo.fecha')) ?> <span class="text-danger">*</span></label>
                <input type="date" class="form-control<?= $inv('fecha_partida') ?>" id="fecha_partida" name="fecha_partida" value="<?= $v('fecha_partida') ?>" required min="2000-01-01">
                <?= $fb('fecha_partida', t('val.fecha')) ?>
            </div>
            <div class="col-md-4">
                <label for="resultado" class="form-label"><?= e(t('campo.resultado')) ?> <span class="text-danger">*</span></label>
                <select class="form-select<?= $inv('resultado') ?>" id="resultado" name="resultado" required>
                    <option value=""><?= e(t('ph.seleccione')) ?></option>
                    <?php foreach (RESULTADOS as $r): ?><option value="<?= e($r) ?>" <?= ($data['resultado'] ?? '') === $r ? 'selected' : '' ?>><?= e(t('enum.' . $r)) ?></option><?php endforeach; ?>
                </select>
                <?= $fb('resultado', t('val.select')) ?>
            </div>
            <div class="col-md-4">
                <label for="duracion_min" class="form-label"><?= e(t('campo.duracion')) ?> <span class="text-danger">*</span></label>
                <input type="number" class="form-control<?= $inv('duracion_min') ?>" id="duracion_min" name="duracion_min" value="<?= $v('duracion_min') ?>" required min="1" max="300" step="1">
                <?= $fb('duracion_min', t('val.duracion')) ?>
            </div>
            <div class="col-6 col-md-4">
                <label for="puntos_favor" class="form-label"><?= e(t('campo.pf')) ?> <span class="text-danger">*</span></label>
                <input type="number" class="form-control<?= $inv('puntos_favor') ?>" id="puntos_favor" name="puntos_favor" value="<?= $v('puntos_favor') ?>" required min="0" max="999" step="1">
                <?= $fb('puntos_favor', t('val.puntos')) ?>
            </div>
            <div class="col-6 col-md-4">
                <label for="puntos_contra" class="form-label"><?= e(t('campo.pc')) ?> <span class="text-danger">*</span></label>
                <input type="number" class="form-control<?= $inv('puntos_contra') ?>" id="puntos_contra" name="puntos_contra" value="<?= $v('puntos_contra') ?>" required min="0" max="999" step="1">
                <?= $fb('puntos_contra', t('val.puntos')) ?>
            </div>
            <div class="col-md-4">
                <label for="premio_usd" class="form-label"><?= e(t('campo.premio')) ?> <span class="text-danger">*</span></label>
                <div class="input-group has-validation">
                    <span class="input-group-text">USD $</span>
                    <input type="number" class="form-control<?= $inv('premio_usd') ?>" id="premio_usd" name="premio_usd" value="<?= $v('premio_usd') ?>" required min="0" step="0.01">
                    <?= $fb('premio_usd', t('val.presupuesto')) ?>
                </div>
            </div>
            <div class="col-12">
                <label for="notas" class="form-label"><?= e(t('campo.notas')) ?></label>
                <input type="text" class="form-control<?= $inv('notas') ?>" id="notas" name="notas" value="<?= $v('notas') ?>" maxlength="255" placeholder="<?= e(t('ph.notas')) ?>">
                <?= $fb('notas', t('val.notas')) ?>
            </div>
        </div></div>
        <div class="d-flex justify-content-end gap-2">
            <a href="<?= e($volverEquipo) ?>" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i><?= e(t('btn.cancelar')) ?></a>
            <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i><?= e($accion === 'nueva' ? t('btn.guardar') : t('btn.actualizar')) ?></button>
        </div>
    </form>
    <?php
    require __DIR__ . '/includes/footer.php';
    exit;
}

// ------------------------------------------------------------------ Listado
$q         = mb_substr(clean($_GET['q'] ?? ''), 0, 60);
$resultado = pick($_GET['resultado'] ?? '', RESULTADOS);
$juego     = pick($_GET['juego'] ?? '', JUEGOS);
$desde     = is_valid_date((string)($_GET['desde'] ?? '')) ? $_GET['desde'] : '';
$hasta     = is_valid_date((string)($_GET['hasta'] ?? '')) ? $_GET['hasta'] : '';
$page      = max(1, int_param($_GET['page'] ?? 1));

$where = [];
$params = [];
if ($equipo)        { $where[] = 'p.equipo_id = ?'; $params[] = $equipoId; }
if ($q !== '') {
    $like = '%' . addcslashes($q, '%_\\') . '%';
    $where[] = '(p.torneo LIKE ? OR p.rival LIKE ? OR e.nombre LIKE ?)';
    array_push($params, $like, $like, $like);
}
if ($resultado !== '') { $where[] = 'p.resultado = ?'; $params[] = $resultado; }
if ($juego !== '' && !$equipo) { $where[] = 'e.juego = ?'; $params[] = $juego; }
if ($desde !== '') { $where[] = 'p.fecha_partida >= ?'; $params[] = $desde; }
if ($hasta !== '') { $where[] = 'p.fecha_partida <= ?'; $params[] = $hasta; }
$whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

$c = db()->prepare("SELECT COUNT(*) FROM partidas p INNER JOIN equipos e ON e.equipo_id = p.equipo_id $whereSql");
$c->execute($params);
$total = (int)$c->fetchColumn();
$pages = max(1, (int)ceil($total / PER_PAGE));
$page = min($page, $pages);
$offset = ($page - 1) * PER_PAGE;

$s = db()->prepare("SELECT p.*, e.nombre AS equipo, e.tag, e.juego
                    FROM partidas p
                    INNER JOIN equipos e ON e.equipo_id = p.equipo_id
                    $whereSql
                    ORDER BY p.fecha_partida DESC, p.equipo_id, p.num_partida DESC
                    LIMIT " . PER_PAGE . " OFFSET $offset");
$s->execute($params);
$partidas = $s->fetchAll();

$resumen = null;
if ($equipo) {
    $r = db()->prepare("SELECT COUNT(*) total, SUM(resultado = 'victoria') v, SUM(resultado = 'derrota') d,
                               SUM(resultado = 'empate') em, COALESCE(SUM(premio_usd), 0) premios
                        FROM partidas WHERE equipo_id = ?");
    $r->execute([$equipoId]);
    $resumen = $r->fetch();
}

$hayFiltros = $q !== '' || $resultado !== '' || $juego !== '' || $desde !== '' || $hasta !== '';
$pageTitle = $equipo ? $equipo['nombre'] : t('partidas.titulo');
require __DIR__ . '/includes/header.php';
?>
<?php if ($equipo): ?>
    <nav aria-label="breadcrumb"><ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="entidad_debil.php"><?= e(t('nav.partidas')) ?></a></li>
        <li class="breadcrumb-item active" aria-current="page"><?= e($equipo['nombre']) ?></li>
    </ol></nav>
    <div class="team-header card shadow-sm mb-4">
        <div class="card-body d-flex flex-column flex-md-row justify-content-between gap-3 align-items-md-center">
            <div>
                <h1 class="display-title mb-1"><span class="team-tag fs-6 align-middle"><?= e($equipo['tag']) ?></span><?= e($equipo['nombre']) ?></h1>
                <div class="text-body-secondary"><?= e($equipo['juego']) ?> · <?= e(t('region.' . $equipo['region'])) ?> · ELO <?= (int)$equipo['ranking_elo'] ?> · <?= badge_estado($equipo['estado']) ?></div>
            </div>
            <div class="d-flex gap-2">
                <a href="editar.php?id=<?= (int)$equipoId ?>" class="btn btn-outline-primary"><i class="bi bi-pencil-square me-1"></i><?= e(t('btn.editar_equipo')) ?></a>
                <a href="entidad_debil.php?accion=nueva&amp;equipo=<?= (int)$equipoId ?>" class="btn btn-accent"><i class="bi bi-plus-circle me-1"></i><?= e(t('partidas.nueva')) ?></a>
            </div>
        </div>
        <div class="card-footer row g-0 text-center small">
            <div class="col"><div class="fw-bold fs-5"><?= (int)$resumen['total'] ?></div><?= e(t('stat.partidas')) ?></div>
            <div class="col text-success"><div class="fw-bold fs-5"><?= (int)$resumen['v'] ?></div><?= e(t('enum.victoria')) ?></div>
            <div class="col text-danger"><div class="fw-bold fs-5"><?= (int)$resumen['d'] ?></div><?= e(t('enum.derrota')) ?></div>
            <div class="col text-warning-emphasis"><div class="fw-bold fs-5"><?= (int)$resumen['em'] ?></div><?= e(t('enum.empate')) ?></div>
            <div class="col"><div class="fw-bold fs-5"><?= e(money($resumen['premios'])) ?></div><?= e(t('stat.premios')) ?></div>
        </div>
    </div>
<?php else: ?>
    <div class="hero mb-4">
        <div>
            <h1 class="display-title mb-1"><i class="bi bi-controller me-2"></i><?= e(t('partidas.titulo')) ?></h1>
            <p class="text-body-secondary mb-0"><?= e(t('partidas.subtitulo')) ?></p>
        </div>
    </div>
<?php endif; ?>

<form class="card card-body mb-3 filter-card" method="get" action="entidad_debil.php" role="search">
    <?php if ($equipo): ?><input type="hidden" name="equipo" value="<?= (int)$equipoId ?>"><?php endif; ?>
    <div class="row g-2 align-items-end">
        <div class="col-12 col-lg-4">
            <label for="q" class="form-label small"><?= e(t('filtro.buscar')) ?></label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-search"></i></span>
                <input type="search" class="form-control" id="q" name="q" value="<?= e($q) ?>" maxlength="60" placeholder="<?= e(t('filtro.buscar_partidas_ph')) ?>">
            </div>
        </div>
        <div class="col-6 col-md-3 col-lg-2">
            <label for="resultado" class="form-label small"><?= e(t('campo.resultado')) ?></label>
            <select class="form-select" id="resultado" name="resultado">
                <option value=""><?= e(t('filtro.todos')) ?></option>
                <?php foreach (RESULTADOS as $r): ?><option value="<?= e($r) ?>" <?= $resultado === $r ? 'selected' : '' ?>><?= e(t('enum.' . $r)) ?></option><?php endforeach; ?>
            </select>
        </div>
        <?php if (!$equipo): ?>
        <div class="col-6 col-md-3 col-lg-2">
            <label for="juego" class="form-label small"><?= e(t('campo.juego')) ?></label>
            <select class="form-select" id="juego" name="juego">
                <option value=""><?= e(t('filtro.todos')) ?></option>
                <?php foreach (JUEGOS as $j): ?><option value="<?= e($j) ?>" <?= $juego === $j ? 'selected' : '' ?>><?= e($j) ?></option><?php endforeach; ?>
            </select>
        </div>
        <?php endif; ?>
        <div class="col-6 col-md-3 col-lg-2">
            <label for="desde" class="form-label small"><?= e(t('filtro.desde')) ?></label>
            <input type="date" class="form-control" id="desde" name="desde" value="<?= e($desde) ?>">
        </div>
        <div class="col-6 col-md-3 col-lg-2">
            <label for="hasta" class="form-label small"><?= e(t('filtro.hasta')) ?></label>
            <input type="date" class="form-control" id="hasta" name="hasta" value="<?= e($hasta) ?>">
        </div>
        <div class="col-12 d-flex gap-2 justify-content-end">
            <?php if ($hayFiltros): ?>
                <a href="<?= e($equipo ? $volverEquipo : 'entidad_debil.php') ?>" class="btn btn-outline-secondary"><i class="bi bi-x-circle me-1"></i><?= e(t('btn.limpiar')) ?></a>
            <?php endif; ?>
            <button class="btn btn-primary" type="submit"><i class="bi bi-funnel me-1"></i><?= e(t('btn.filtrar')) ?></button>
        </div>
    </div>
</form>

<div class="d-flex justify-content-between align-items-center mb-2 small text-body-secondary">
    <span><?= e(t($total === 1 ? 'partidas.resultado_uno' : 'partidas.resultados', $total)) ?></span>
    <span><?= e(t('pag.pagina', $page, $pages)) ?></span>
</div>

<?php if (!$partidas): ?>
    <div class="alert alert-warning d-flex align-items-center gap-2" role="alert">
        <i class="bi bi-exclamation-triangle-fill"></i><?= e($equipo && !$hayFiltros ? t('partidas.vacio_equipo') : t('partidas.vacio')) ?>
    </div>
<?php else: ?>
    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                <tr>
                    <th>#</th>
                    <?php if (!$equipo): ?><th><?= e(t('campo.equipo')) ?></th><?php endif; ?>
                    <th><?= e(t('campo.fecha')) ?></th>
                    <th><?= e(t('campo.torneo')) ?></th>
                    <th class="d-none d-md-table-cell"><?= e(t('campo.rival')) ?></th>
                    <th><?= e(t('campo.resultado')) ?></th>
                    <th class="text-center"><?= e(t('campo.marcador')) ?></th>
                    <th class="text-end d-none d-lg-table-cell"><?= e(t('campo.duracion_corto')) ?></th>
                    <th class="text-end d-none d-sm-table-cell"><?= e(t('campo.premio')) ?></th>
                    <th class="text-end"><?= e(t('campo.acciones')) ?></th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($partidas as $p): ?>
                    <tr>
                        <td class="text-body-secondary"><?= (int)$p['num_partida'] ?></td>
                        <?php if (!$equipo): ?>
                            <td><a href="entidad_debil.php?equipo=<?= (int)$p['equipo_id'] ?>" class="text-decoration-none"><span class="team-tag"><?= e($p['tag']) ?></span><?= e($p['equipo']) ?></a></td>
                        <?php endif; ?>
                        <td class="text-nowrap"><?= e(fdate($p['fecha_partida'])) ?></td>
                        <td><?= e($p['torneo']) ?><?php if ($p['notas']): ?> <i class="bi bi-sticky text-body-secondary" title="<?= e($p['notas']) ?>"></i><?php endif; ?></td>
                        <td class="d-none d-md-table-cell"><?= e($p['rival']) ?></td>
                        <td><?= badge_estado($p['resultado']) ?></td>
                        <td class="text-center fw-semibold"><?= (int)$p['puntos_favor'] ?> – <?= (int)$p['puntos_contra'] ?></td>
                        <td class="text-end d-none d-lg-table-cell"><?= (int)$p['duracion_min'] ?> min</td>
                        <td class="text-end d-none d-sm-table-cell"><?= e(money($p['premio_usd'])) ?></td>
                        <td class="text-end text-nowrap">
                            <a href="entidad_debil.php?accion=editar&amp;equipo=<?= (int)$p['equipo_id'] ?>&amp;num=<?= (int)$p['num_partida'] ?>" class="btn btn-sm btn-outline-primary" title="<?= e(t('btn.editar')) ?>" aria-label="<?= e(t('btn.editar')) ?>"><i class="bi bi-pencil-square"></i></a>
                            <button type="button" class="btn btn-sm btn-outline-danger js-delete" title="<?= e(t('btn.eliminar')) ?>" aria-label="<?= e(t('btn.eliminar')) ?>"
                                    data-action="entidad_debil.php"
                                    data-fields='<?= e(json_encode(['accion' => 'eliminar', 'equipo' => (int)$p['equipo_id'], 'num' => (int)$p['num_partida']])) ?>'
                                    data-name="<?= e(t('partidas.etiqueta', (int)$p['num_partida'], $p['equipo'] ?? $equipo['nombre'], $p['rival'])) ?>">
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
