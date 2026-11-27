<?php
/** Edición de un equipo existente. */
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';

$id = int_param($_GET['id'] ?? 0);
$stmt = db()->prepare('SELECT * FROM equipos WHERE equipo_id = ?');
$stmt->execute([$id]);
$original = $stmt->fetch();
if (!$original) {
    flash('warning', 'msg.no_encontrado');
    redirect('index.php');
}

$data = $original;
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_require('editar.php?id=' . $id);
    [$data, $errors] = validate_equipo($_POST);
    if (!$errors) {
        try {
            $stmt = db()->prepare(
                'UPDATE equipos SET nombre = :nombre, tag = :tag, juego = :juego, region = :region, capitan = :capitan,
                        correo_contacto = :correo_contacto, fecha_fundacion = :fecha_fundacion, num_jugadores = :num_jugadores,
                        ranking_elo = :ranking_elo, presupuesto_usd = :presupuesto_usd, estado = :estado, descripcion = :descripcion
                 WHERE equipo_id = :id'
            );
            $stmt->execute($data + ['id' => $id]);
            flash($stmt->rowCount() ? 'success' : 'info', $stmt->rowCount() ? 'msg.equipo_actualizado' : 'msg.sin_cambios', [$data['nombre']]);
            redirect('index.php');
        } catch (PDOException $ex) {
            if ($ex->getCode() === '23000') {
                flash('warning', 'msg.duplicado');
                $errors['nombre'] = $errors['tag'] = t('val.duplicado');
            } else {
                throw $ex;
            }
        }
    } else {
        flash('danger', 'msg.revisa_form');
    }
}

$action = 'editar.php?id=' . $id;
$submitLabel = t('btn.actualizar');
$pageTitle = t('equipos.editar');
require __DIR__ . '/includes/header.php';
?>
<nav aria-label="breadcrumb"><ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="index.php"><?= e(t('nav.equipos')) ?></a></li>
    <li class="breadcrumb-item active" aria-current="page"><?= e(t('equipos.editar')) ?></li>
</ol></nav>
<h1 class="display-title mb-1"><i class="bi bi-pencil-square me-2"></i><?= e(t('equipos.editar')) ?></h1>
<p class="text-body-secondary mb-3"><span class="team-tag"><?= e($original['tag']) ?></span><?= e($original['nombre']) ?> · ID <?= (int)$id ?></p>
<?php require __DIR__ . '/includes/form_equipo.php'; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
