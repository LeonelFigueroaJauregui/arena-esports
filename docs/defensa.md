# Guía para la defensa oral

## 1. La relación identificadora (entidad fuerte y débil)

```sql
CREATE TABLE partidas (
  equipo_id   INT UNSIGNED      NOT NULL,   -- (1)
  num_partida SMALLINT UNSIGNED NOT NULL,   -- (2)
  ...
  PRIMARY KEY (equipo_id, num_partida),     -- (3)
  CONSTRAINT fk_partidas_equipo FOREIGN KEY (equipo_id)
    REFERENCES equipos (equipo_id)
    ON DELETE CASCADE ON UPDATE CASCADE      -- (4)
);
```

1. `equipo_id` es la llave foránea que apunta al equipo dueño de la partida.
2. `num_partida` es el **discriminador**: numera las partidas *dentro* de cada equipo (1, 2, 3…). El equipo 4 y el equipo 7 pueden tener cada uno su partida #1.
3. La llave primaria es **compuesta**: la partida se identifica por "equipo + número". Como la llave del padre forma parte de la llave del hijo, la relación es **identificadora**.
4. `ON DELETE CASCADE`: si se borra el equipo, MySQL borra sus partidas automáticamente (una partida no puede existir sin su equipo). `ON UPDATE CASCADE`: si cambiara el `equipo_id`, se actualiza también en sus partidas.

**Pregunta típica:** *¿Por qué no le pusiste un `partida_id` AUTO_INCREMENT?* — Porque entonces la partida tendría identidad propia y sería una entidad fuerte. El requisito pedía una entidad débil, que depende del equipo para identificarse.

**Cómo se calcula `num_partida`** (`entidad_debil.php`):
```php
$pdo->beginTransaction();
$s = $pdo->prepare('SELECT COALESCE(MAX(num_partida), 0) + 1 FROM partidas WHERE equipo_id = ? FOR UPDATE');
$s->execute([$equipoId]);       // siguiente número del equipo
$nuevo = (int)$s->fetchColumn();
... INSERT ...
$pdo->commit();
```
- `MAX(num_partida)` busca el último número del equipo; `COALESCE(..., 0) + 1` da 1 si aún no tiene partidas.
- `FOR UPDATE` bloquea esas filas hasta el `commit`, así dos usuarios no pueden tomar el mismo número a la vez.

## 2. La consulta JOIN (`reporte_join.php`)

```sql
SELECT e.equipo_id, e.nombre, e.tag, e.juego, e.region,
       COUNT(p.num_partida)                         AS total_partidas,  -- (1)
       COALESCE(SUM(p.resultado = 'victoria'), 0)   AS victorias,       -- (2)
       COALESCE(SUM(p.resultado = 'derrota'), 0)    AS derrotas,
       COALESCE(SUM(p.resultado = 'empate'), 0)     AS empates,
       ROUND(100 * SUM(p.resultado = 'victoria')
             / NULLIF(COUNT(p.num_partida), 0), 1)  AS pct_victorias,   -- (3)
       COALESCE(SUM(p.premio_usd), 0)               AS premios_usd,
       MAX(p.fecha_partida)                         AS ultima_partida   -- (4)
FROM equipos e
INNER JOIN partidas p ON p.equipo_id = e.equipo_id                      -- (5)
WHERE e.juego = ?                                                       -- (6)
GROUP BY e.equipo_id, e.nombre, e.tag, e.juego, e.region                -- (7)
ORDER BY pct_victorias DESC, victorias DESC, premios_usd DESC           -- (8)
LIMIT 10 OFFSET 0;                                                      -- (9)
```

1. `COUNT(p.num_partida)` cuenta las partidas del equipo. Se cuenta una columna de `partidas` (y no `*`) para que en el LEFT JOIN un equipo sin partidas dé **0** y no 1.
2. `p.resultado = 'victoria'` vale 1 si es verdad y 0 si no; `SUM` de eso = número de victorias. `COALESCE(..., 0)` cambia `NULL` por 0 en equipos sin partidas.
3. Porcentaje de victorias. `NULLIF(x, 0)` convierte 0 en `NULL` para no dividir entre cero.
4. `MAX` de la fecha = última partida jugada.
5. **INNER JOIN** une cada equipo con sus partidas y descarta equipos sin partidas. Con **LEFT JOIN** se conservan todos los equipos; las columnas de `partidas` llegan en `NULL`.
6. El filtro solo se agrega si el usuario eligió un juego, y su valor viaja como parámetro (`?`), nunca pegado al texto SQL.
7. `GROUP BY` junta todas las filas de un mismo equipo en una sola para poder sumar y contar.
8. Ordena del mejor al peor; en descendente los `NULL` (equipos sin partidas) quedan al final.
9. Paginación: 10 filas por página, `OFFSET = (página − 1) × 10`.

**Pregunta típica:** *¿Qué diferencia ves entre INNER y LEFT?* — En la app, con INNER salen 45 equipos (los que han jugado). Con LEFT salen los 100, y los 55 sin partidas aparecen con 0 y "Sin partidas".

## 3. El token CSRF

**El ataque:** otra página web podría tener un formulario oculto que mande un POST a `eliminar.php` aprovechando que el navegador de la víctima ya tiene la sesión abierta en ArenaGG.

**La defensa** (`includes/security.php`):
```php
function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));   // (1)
    }
    return $_SESSION['csrf_token'];
}
function csrf_field(): string {                                 // (2)
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}
function csrf_valid(): bool {
    $sent = $_POST['csrf_token'] ?? '';
    return is_string($sent) && hash_equals(csrf_token(), $sent); // (3)
}
function csrf_require(string $redirect = 'index.php'): void {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_valid()) { // (4)
        flash('danger', 'msg.csrf');
        redirect($redirect);
    }
}
```
1. Se genera un número aleatorio de 64 caracteres y se guarda en la sesión del usuario (en el servidor).
2. Cada formulario POST lleva ese token en un campo oculto.
3. Al recibir el formulario se compara el token enviado con el de la sesión. `hash_equals` compara en tiempo constante para no dar pistas por cuánto tarda.
4. Si no es POST o el token no coincide, se rechaza la operación y se muestra un aviso. La página atacante no puede leer el token porque está en otro dominio.

Además, la cookie de sesión es `SameSite=Lax` y `HttpOnly`, y borrar solo se puede por POST (nunca por un enlace GET).

## 4. Otras preguntas probables

- **¿Cómo evitas la inyección SQL?** Todas las consultas usan `prepare()` + `execute([...])` con `ATTR_EMULATE_PREPARES = false`: el SQL y los datos viajan separados al servidor. El orden y el tipo de JOIN se eligen de listas cerradas en PHP (`pick()`), nunca se pega lo que manda el usuario.
- **¿Cómo evitas XSS?** Toda salida pasa por `e()`, que usa `htmlspecialchars($v, ENT_QUOTES, 'UTF-8')`. Un nombre `<script>` se muestra como texto.
- **¿Dónde están las credenciales?** En `.env` (no se sube a GitHub, está en `.gitignore`). `config/config.php` lo lee. El `.htaccess` raíz bloquea `.env`, y `config/`, `includes/`, `lang/` y `sql/` tienen su propio `.htaccess` con `Require all denied`.
- **¿Cómo persiste el tema?** `app.js` guarda el tema en `localStorage` y en una cookie. PHP lee la cookie y escribe `data-bs-theme` en `<html>` antes de enviar la página, por eso no parpadea.
- **¿Cómo funciona el idioma?** `?lang=en` guarda el idioma en `$_SESSION` y en una cookie. `bootstrap.php` carga `lang/en.php`, un arreglo de claves → textos, y `t('clave')` devuelve el texto.
- **Si el profe pide un cambio en vivo:** por ejemplo, "agrega el filtro por región en partidas": en `entidad_debil.php` se añade `$region = pick($_GET['region'] ?? '', REGIONES);`, la condición `if ($region !== '') { $where[] = 'e.region = ?'; $params[] = $region; }` y un `<select name="region">` copiado del de `index.php`.
