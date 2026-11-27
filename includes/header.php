<?php
/** Encabezado común: <head>, navbar, selector de idioma y de tema. */
declare(strict_types=1);
$current = basename($_SERVER['SCRIPT_NAME']);
$nav = [
    'index.php'         => ['bi-people-fill', 'nav.equipos'],
    'entidad_debil.php' => ['bi-controller', 'nav.partidas'],
    'reporte_join.php'  => ['bi-bar-chart-line-fill', 'nav.reporte'],
];
?>
<!doctype html>
<html lang="<?= e($LANG) ?>" data-bs-theme="<?= e($THEME) ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e(($pageTitle ?? '') !== '' ? $pageTitle . ' · ' : '') ?>ArenaGG</title>
    <script>
        // Aplica el tema guardado antes de pintar la página (evita el parpadeo).
        (function () {
            try {
                var saved = localStorage.getItem('theme');
                if (saved === 'dark' || saved === 'light') {
                    document.documentElement.setAttribute('data-bs-theme', saved);
                    document.cookie = 'theme=' + saved + ';path=/;max-age=31536000;samesite=lax';
                }
            } catch (e) {}
        })();
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
          integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="assets/css/styles.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg arena-nav sticky-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="index.php">
            <span class="brand-logo"><i class="bi bi-trophy-fill"></i></span>
            <span class="brand-text">Arena<span class="text-accent">GG</span></span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"
                aria-controls="mainNav" aria-expanded="false" aria-label="<?= e(t('nav.menu')) ?>">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <?php foreach ($nav as $file => [$icon, $label]): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= $current === $file ? 'active' : '' ?>" href="<?= e($file) ?>"
                            <?= $current === $file ? 'aria-current="page"' : '' ?>>
                            <i class="bi <?= e($icon) ?> me-1"></i><?= e(t($label)) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <a href="crear.php" class="btn btn-accent btn-sm"><i class="bi bi-plus-circle me-1"></i><?= e(t('btn.nuevo_equipo')) ?></a>
                <div class="btn-group btn-group-sm" role="group" aria-label="<?= e(t('nav.idioma')) ?>">
                    <?php foreach (LANGS as $l): ?>
                        <a href="<?= e(url_with(['lang' => $l])) ?>"
                           class="btn <?= $LANG === $l ? 'btn-light' : 'btn-outline-light' ?>"><?= strtoupper($l) ?></a>
                    <?php endforeach; ?>
                </div>
                <button type="button" class="btn btn-outline-light btn-sm" id="themeToggle"
                        data-label-dark="<?= e(t('nav.tema_oscuro')) ?>" data-label-light="<?= e(t('nav.tema_claro')) ?>"
                        title="<?= e(t('nav.tema')) ?>" aria-label="<?= e(t('nav.tema')) ?>">
                    <i class="bi <?= $THEME === 'dark' ? 'bi-sun-fill' : 'bi-moon-stars-fill' ?>"></i>
                </button>
            </div>
        </div>
    </div>
</nav>
<main class="container py-4">
