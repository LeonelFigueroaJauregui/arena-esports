<?php
/**
 * Configuración general. Lee las credenciales desde el archivo .env
 * (que no se sube a GitHub) para no escribirlas en el código.
 * Esta carpeta está bloqueada al público con config/.htaccess.
 */
declare(strict_types=1);

function env_load(string $file): array
{
    $vars = [];
    if (!is_readable($file)) {
        return $vars;
    }
    foreach (file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        $line = trim($line);
        if ($line === '' || $line[0] === '#' || !str_contains($line, '=')) {
            continue;
        }
        [$k, $v] = array_map('trim', explode('=', $line, 2));
        $vars[$k] = trim($v, "\"'");
    }
    return $vars;
}

$__env = env_load(dirname(__DIR__) . '/.env');

define('DB_HOST', $__env['DB_HOST'] ?? '127.0.0.1');
define('DB_PORT', $__env['DB_PORT'] ?? '3306');
define('DB_NAME', $__env['DB_NAME'] ?? 'arena_esports');
define('DB_USER', $__env['DB_USER'] ?? 'root');
define('DB_PASS', $__env['DB_PASS'] ?? '');
define('APP_DEBUG', ($__env['APP_DEBUG'] ?? 'false') === 'true');
define('PER_PAGE', 10);

unset($__env);
