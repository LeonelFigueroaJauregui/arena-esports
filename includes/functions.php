<?php
/**
 * Catálogos, validaciones y utilidades de URL / paginación.
 */
declare(strict_types=1);

const JUEGOS = ['League of Legends', 'Valorant', 'Counter-Strike 2', 'Dota 2', 'Rocket League', 'Fortnite'];
const REGIONES = ['LATAM Norte', 'LATAM Sur', 'Norteamérica', 'Europa', 'Asia', 'Brasil'];
const ESTADOS = ['activo', 'inactivo', 'suspendido'];
const RESULTADOS = ['victoria', 'derrota', 'empate'];

/** Lee un valor de un catálogo; si no es válido devuelve ''. */
function pick(mixed $v, array $allowed): string
{
    return (is_string($v) && in_array($v, $allowed, true)) ? $v : '';
}

/** Entero positivo de la URL o del formulario (0 si no es válido). */
function int_param(mixed $v): int
{
    return (is_string($v) || is_int($v)) && ctype_digit((string)$v) ? (int)$v : 0;
}

/**
 * Construye la URL actual cambiando solo los parámetros indicados.
 * Así la paginación conserva búsqueda, filtros e idioma.
 */
function url_with(array $changes, ?string $page = null): string
{
    $params = array_merge($_GET, $changes);
    $params = array_filter($params, fn($v) => $v !== null && $v !== '');
    $base = $page ?? basename($_SERVER['SCRIPT_NAME']);
    return $base . ($params ? '?' . http_build_query($params) : '');
}

/** Dibuja la paginación de Bootstrap. */
function pagination(int $total, int $page, int $perPage): string
{
    $pages = max(1, (int)ceil($total / $perPage));
    if ($pages === 1) {
        return '';
    }
    $html = '<nav aria-label="' . e(t('pag.label')) . '"><ul class="pagination justify-content-center flex-wrap mb-0">';
    $item = function (int $p, string $label, bool $disabled = false, bool $active = false) {
        $cls = 'page-item' . ($disabled ? ' disabled' : '') . ($active ? ' active' : '');
        $href = $disabled ? '#' : e(url_with(['page' => $p]));
        return "<li class=\"$cls\"><a class=\"page-link\" href=\"$href\"" . ($active ? ' aria-current="page"' : '') . ">$label</a></li>";
    };
    $html .= $item($page - 1, '<i class="bi bi-chevron-left"></i>', $page <= 1);
    $start = max(1, $page - 2);
    $end = min($pages, $page + 2);
    if ($start > 1) {
        $html .= $item(1, '1') . ($start > 2 ? '<li class="page-item disabled"><span class="page-link">…</span></li>' : '');
    }
    for ($p = $start; $p <= $end; $p++) {
        $html .= $item($p, (string)$p, false, $p === $page);
    }
    if ($end < $pages) {
        $html .= ($end < $pages - 1 ? '<li class="page-item disabled"><span class="page-link">…</span></li>' : '') . $item($pages, (string)$pages);
    }
    $html .= $item($page + 1, '<i class="bi bi-chevron-right"></i>', $page >= $pages);
    return $html . '</ul></nav>';
}

function is_valid_date(string $d): bool
{
    $dt = DateTime::createFromFormat('Y-m-d', $d);
    return $dt !== false && $dt->format('Y-m-d') === $d;
}

/**
 * Valida el formulario de equipos en el servidor.
 * Devuelve [datos_limpios, errores_por_campo].
 */
function validate_equipo(array $in): array
{
    $d = [
        'nombre'          => clean($in['nombre'] ?? ''),
        'tag'             => strtoupper(clean($in['tag'] ?? '')),
        'juego'           => pick($in['juego'] ?? '', JUEGOS),
        'region'          => pick($in['region'] ?? '', REGIONES),
        'capitan'         => clean($in['capitan'] ?? ''),
        'correo_contacto' => clean($in['correo_contacto'] ?? ''),
        'fecha_fundacion' => clean($in['fecha_fundacion'] ?? ''),
        'num_jugadores'   => clean($in['num_jugadores'] ?? ''),
        'ranking_elo'     => clean($in['ranking_elo'] ?? ''),
        'presupuesto_usd' => clean($in['presupuesto_usd'] ?? ''),
        'estado'          => pick($in['estado'] ?? '', ESTADOS),
        'descripcion'     => clean($in['descripcion'] ?? ''),
    ];
    $err = [];
    $len = fn($s) => mb_strlen($s, 'UTF-8');

    if ($len($d['nombre']) < 3 || $len($d['nombre']) > 60) $err['nombre'] = t('val.nombre');
    if (!preg_match('/^[A-Z0-9]{2,5}$/', $d['tag'])) $err['tag'] = t('val.tag');
    if ($d['juego'] === '') $err['juego'] = t('val.select');
    if ($d['region'] === '') $err['region'] = t('val.select');
    if ($len($d['capitan']) < 3 || $len($d['capitan']) > 60) $err['capitan'] = t('val.capitan');
    if (!filter_var($d['correo_contacto'], FILTER_VALIDATE_EMAIL) || $len($d['correo_contacto']) > 120) $err['correo_contacto'] = t('val.correo');
    if (!is_valid_date($d['fecha_fundacion']) || $d['fecha_fundacion'] > date('Y-m-d') || $d['fecha_fundacion'] < '2000-01-01') $err['fecha_fundacion'] = t('val.fecha_fund');
    if (filter_var($d['num_jugadores'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 10]]) === false) $err['num_jugadores'] = t('val.jugadores');
    if (filter_var($d['ranking_elo'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 4000]]) === false) $err['ranking_elo'] = t('val.elo');
    if (!preg_match('/^\d{1,8}(\.\d{1,2})?$/', $d['presupuesto_usd'])) $err['presupuesto_usd'] = t('val.presupuesto');
    if ($d['estado'] === '') $err['estado'] = t('val.select');
    if ($len($d['descripcion']) > 1000) $err['descripcion'] = t('val.descripcion');

    $d['descripcion'] = $d['descripcion'] === '' ? null : $d['descripcion'];
    return [$d, $err];
}

/** Valida el formulario de partidas (entidad débil). */
function validate_partida(array $in): array
{
    $d = [
        'torneo'        => clean($in['torneo'] ?? ''),
        'rival'         => clean($in['rival'] ?? ''),
        'fecha_partida' => clean($in['fecha_partida'] ?? ''),
        'resultado'     => pick($in['resultado'] ?? '', RESULTADOS),
        'puntos_favor'  => clean($in['puntos_favor'] ?? ''),
        'puntos_contra' => clean($in['puntos_contra'] ?? ''),
        'duracion_min'  => clean($in['duracion_min'] ?? ''),
        'premio_usd'    => clean($in['premio_usd'] ?? ''),
        'notas'         => clean($in['notas'] ?? ''),
    ];
    $err = [];
    $len = fn($s) => mb_strlen($s, 'UTF-8');
    $intIn = fn($v, $a, $b) => filter_var($v, FILTER_VALIDATE_INT, ['options' => ['min_range' => $a, 'max_range' => $b]]) !== false;

    if ($len($d['torneo']) < 3 || $len($d['torneo']) > 80) $err['torneo'] = t('val.torneo');
    if ($len($d['rival']) < 2 || $len($d['rival']) > 60) $err['rival'] = t('val.rival');
    if (!is_valid_date($d['fecha_partida']) || $d['fecha_partida'] < '2000-01-01') $err['fecha_partida'] = t('val.fecha');
    if ($d['resultado'] === '') $err['resultado'] = t('val.select');
    if (!$intIn($d['puntos_favor'], 0, 999)) $err['puntos_favor'] = t('val.puntos');
    if (!$intIn($d['puntos_contra'], 0, 999)) $err['puntos_contra'] = t('val.puntos');
    if (!$intIn($d['duracion_min'], 1, 300)) $err['duracion_min'] = t('val.duracion');
    if (!preg_match('/^\d{1,8}(\.\d{1,2})?$/', $d['premio_usd'])) $err['premio_usd'] = t('val.presupuesto');
    if ($len($d['notas']) > 255) $err['notas'] = t('val.notas');

    // Coherencia entre resultado y marcador
    if (!isset($err['puntos_favor']) && !isset($err['puntos_contra']) && $d['resultado'] !== '') {
        $pf = (int)$d['puntos_favor'];
        $pc = (int)$d['puntos_contra'];
        if (($d['resultado'] === 'victoria' && $pf <= $pc) || ($d['resultado'] === 'derrota' && $pf >= $pc) || ($d['resultado'] === 'empate' && $pf !== $pc)) {
            $err['resultado'] = t('val.marcador');
        }
    }
    $d['notas'] = $d['notas'] === '' ? null : $d['notas'];
    return [$d, $err];
}

/** Clases de Bootstrap para las etiquetas de estado / resultado. */
function badge_estado(string $s): string
{
    $map = ['activo' => 'success', 'inactivo' => 'secondary', 'suspendido' => 'danger',
            'victoria' => 'success', 'derrota' => 'danger', 'empate' => 'warning'];
    $cls = $map[$s] ?? 'secondary';
    $txt = $cls === 'warning' ? 'text-dark' : '';
    return '<span class="badge text-bg-' . $cls . ' ' . $txt . '">' . e(t('enum.' . $s)) . '</span>';
}

function money(mixed $n): string
{
    return '$' . number_format((float)$n, 2);
}

/** Formatea una fecha según el idioma activo. */
function fdate(?string $d): string
{
    global $LANG;
    if (!$d) return '—';
    $ts = strtotime($d);
    return $LANG === 'en' ? date('M j, Y', $ts) : date('d/m/Y', $ts);
}
