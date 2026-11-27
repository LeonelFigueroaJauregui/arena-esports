<?php
/**
 * Eliminación de un equipo. Solo acepta POST con token CSRF válido.
 * Gracias a ON DELETE CASCADE, MySQL borra también sus partidas.
 */
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';

csrf_require('index.php');

$id = int_param($_POST['id'] ?? 0);
$back = (string)($_POST['back'] ?? 'index.php');
if (!preg_match('~^index\.php(\?[^\s]*)?$~', $back)) {
    $back = 'index.php';
}

$stmt = db()->prepare('SELECT nombre FROM equipos WHERE equipo_id = ?');
$stmt->execute([$id]);
$nombre = $stmt->fetchColumn();

if ($nombre === false) {
    flash('warning', 'msg.no_encontrado');
} else {
    db()->prepare('DELETE FROM equipos WHERE equipo_id = ?')->execute([$id]);
    flash('success', 'msg.equipo_eliminado', [$nombre]);
}
redirect($back);
