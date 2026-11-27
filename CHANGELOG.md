# Historial de cambios

## [1.0.0] · 2026-11-27 · Iteración 3 (prompt v3)
### Añadido
- Identidad visual de e-sports (morado + cian, Rajdhani), tarjetas de estadísticas y etiquetas por juego.
- Tema claro/oscuro sin parpadeo (cookie leída por PHP + `localStorage`).
- Traducción de regiones, estados y resultados; fechas en formato local.
- README con instalación en Ubuntu y XAMPP; `docs/` con prompts, modelo relacional, pruebas y guía de defensa.
### Corregido
- Etiquetas de juego con bajo contraste en tema oscuro.

## [0.2.0] · 2026-11-27 · Iteración 2 (prompt v2)
### Añadido
- CRUD de equipos y partidas con PDO preparado, token CSRF, escape XSS y validación cliente + servidor.
- Búsqueda, filtros, orden y paginación que conserva parámetros.
- `reporte_join.php` con INNER/LEFT JOIN, métricas y consulta SQL visible.
- Toasts de éxito, error, advertencia e información; modal de confirmación con aviso de cascada.
- Regreso a la misma página con filtros después de eliminar (solo URLs internas).
- 25 pruebas automáticas en navegador.
### Corregido
- Error 500 en `reporte_join.php` con MariaDB: alias de función agregada dentro de `ORDER BY`.

## [0.1.0] · 2026-11-27 · Iteración 1 (prompt v1)
### Añadido
- `sql/database.sql`: `equipos` (entidad fuerte) y `partidas` (entidad débil, PK compuesta, CASCADE).
- 100 equipos y 163 partidas de prueba.
- Estructura de carpetas, `config/` con lectura de `.env` y carpetas privadas bloqueadas con `.htaccess`.
