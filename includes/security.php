<?php
/**
 * Funciones de seguridad: escape XSS, token CSRF y mensajes flash.
 */
declare(strict_types=1);

/** Escapa cualquier dato antes de imprimirlo en HTML (prevención XSS). */
function e(mixed $value): string
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

/** Devuelve (y crea si no existe) el token CSRF de la sesión. */
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/** Campo oculto que se pone dentro de cada formulario POST. */
function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

/** Compara el token recibido con el de la sesión en tiempo constante. */
function csrf_valid(): bool
{
    $sent = $_POST['csrf_token'] ?? '';
    return is_string($sent) && hash_equals(csrf_token(), $sent);
}

/** Corta la petición si el token no coincide (posible ataque CSRF). */
function csrf_require(string $redirect = 'index.php'): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_valid()) {
        flash('danger', 'msg.csrf');
        redirect($redirect);
    }
}

/** Guarda un mensaje para mostrarlo en la siguiente página (patrón PRG). */
function flash(string $type, string $key, array $params = []): void
{
    $_SESSION['flash'][] = ['type' => $type, 'key' => $key, 'params' => $params];
}

function flash_pull(): array
{
    $msgs = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $msgs;
}

/** Redirección interna: solo acepta rutas relativas del propio sitio. */
function redirect(string $to): never
{
    if (preg_match('~^(https?:)?//~i', $to)) {
        $to = 'index.php';
    }
    header('Location: ' . $to);
    exit;
}

/** Limpia texto de entrada: quita espacios y caracteres de control. */
function clean(mixed $v): string
{
    $v = is_string($v) ? $v : '';
    return trim(preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $v) ?? '');
}
