<?php
/**
 * Arranque común de todas las páginas: sesión, idioma, tema, BD y utilidades.
 */
declare(strict_types=1);

session_set_cookie_params([
    'lifetime' => 0,
    'path'     => '/',
    'httponly' => true,
    'samesite' => 'Lax',
    'secure'   => !empty($_SERVER['HTTPS']),
]);
session_start();

require_once dirname(__DIR__) . '/config/db.php';
require_once __DIR__ . '/security.php';
require_once __DIR__ . '/functions.php';

// ---------- Idioma (ES / EN), persiste en sesión y cookie ----------
const LANGS = ['es', 'en'];
if (isset($_GET['lang']) && in_array($_GET['lang'], LANGS, true)) {
    $_SESSION['lang'] = $_GET['lang'];
    setcookie('lang', $_GET['lang'], ['expires' => time() + 31536000, 'path' => '/', 'samesite' => 'Lax']);
}
$LANG = $_SESSION['lang'] ?? (in_array($_COOKIE['lang'] ?? '', LANGS, true) ? $_COOKIE['lang'] : 'es');
$_SESSION['lang'] = $LANG;
$T = require dirname(__DIR__) . "/lang/{$LANG}.php";

/** Traduce una clave del diccionario; admite parámetros estilo sprintf. */
function t(string $key, mixed ...$args): string
{
    global $T;
    $txt = $T[$key] ?? $key;
    return $args ? vsprintf($txt, $args) : $txt;
}

// ---------- Tema (claro / oscuro), lo guarda app.js en una cookie ----------
$THEME = (($_COOKIE['theme'] ?? 'light') === 'dark') ? 'dark' : 'light';

// ---------- Errores: no mostrar detalles en producción ----------
set_exception_handler(function (Throwable $ex) {
    error_log((string)$ex);
    http_response_code(500);
    echo APP_DEBUG ? '<pre>' . e($ex) . '</pre>' : e(t('msg.fatal'));
});
