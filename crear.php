<?php
/** Alta de un equipo (entidad fuerte). */
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';

$data = ['estado' => 'activo', 'num_jugadores' => 5, 'ranking_elo' => 1000, 'presupuesto_usd' => '0.00'];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_require('crear.php');
    [$data, $errors] = validate_equipo($_POST);
    if (!$errors) {
        try {
            $stmt = db()->prepare(
                'INSERT INTO equipos (nombre, tag, juego, region, capitan, correo_contacto, fecha_fundacion,
                                      num_jugadores, ranking_elo, presupuesto_usd, estado, descripcion)
                 VALUES (:nombre, :tag, :juego, :region, :capitan, :correo_contacto, :fecha_fundacion,
                         :num_jugadores, :ranking_elo, :presupuesto_usd, :estado, :descripcion)'
            );
            $stmt->execute($data);
            flash('success', 'msg.equipo_creado', [$data['nombre']]);
            redirect('index.php');
        } catch (PDOException $ex) {
            if ($ex->getCode() === '23000') {   // nombre o tag repetido (UNIQUE)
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

$action = 'crear.php';
$submitLabel = t('btn.guardar');
$pageTitle = t('equipos.nuevo');
require __DIR__ . '/includes/header.php';
?>
<nav aria-label="breadcrumb"><ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="index.php"><?= e(t('nav.equipos')) ?></a></li>
    <li class="breadcrumb-item active" aria-current="page"><?= e(t('equipos.nuevo')) ?></li>
</ol></nav>
<h1 class="display-title mb-3"><i class="bi bi-plus-circle me-2"></i><?= e(t('equipos.nuevo')) ?></h1>
<?php require __DIR__ . '/includes/form_equipo.php'; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
