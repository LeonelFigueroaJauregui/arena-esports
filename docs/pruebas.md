# Pruebas

Entorno: Apache 2.4, PHP 8.3, MariaDB 10.11, Chromium (Playwright). Base de datos recién importada desde `sql/database.sql`.

## Resultado: 25 de 25 pruebas pasaron

| # | Prueba | Cómo se probó | Resultado |
|---|---|---|---|
| 1 | Alta de equipo | Formulario completo → toast de éxito | Pasa |
| 2 | Tag en mayúsculas | `qc26` se guarda como `QC26` | Pasa |
| 3 | Validación en cliente | Nombre de 2 letras y correo inválido → no se envía, 3+ campos en rojo | Pasa |
| 4 | Validación en servidor | Se quitaron las reglas HTML/JS y se envió nombre "X", tag "@@", 50 jugadores, presupuesto −3 → el servidor lo rechaza | Pasa |
| 5 | Duplicado (UNIQUE) | Mismo nombre y tag → advertencia, sin error 500 | Pasa |
| 6 | CSRF | POST con token falso y POST sin token a `eliminar.php` → no inserta ni borra | Pasa |
| 7 | Mensaje CSRF | Se muestra "token CSRF" al rechazar | Pasa |
| 8 | XSS | Equipo llamado `<script>alert('xss')</script>` → se ve como texto, no se ejecuta | Pasa |
| 9 | Inyección SQL | Búsqueda `' OR 1=1 -- ` → 0 resultados, sin error | Pasa |
| 10 | Catálogo manipulado | `?juego=Valorant' OR 1=1` → el filtro se ignora | Pasa |
| 11 | Paginación con filtros | Los enlaces de página conservan región, estado y orden | Pasa |
| 12 | Página 2 filtrada | El filtro sigue aplicado en la página 2 | Pasa |
| 13 | Editar equipo | ELO cambia en la BD | Pasa |
| 14 | Marcador incoherente | "Derrota" con 13–9 → bloqueado | Pasa |
| 15 | Alta de partida | Se guarda como partida #1 | Pasa |
| 16 | Discriminador | La segunda partida recibe #2 | Pasa |
| 17 | Editar partida | Notas actualizadas en la BD | Pasa |
| 18 | Eliminar partida | Desde el modal | Pasa |
| 19 | Reporte JOIN | El equipo nuevo aparece en el reporte de Valorant | Pasa |
| 20 | Cascada | Eliminar el equipo borra sus partidas; el modal avisa "ON DELETE CASCADE" | Pasa |
| 21 | Regreso con filtros | Tras borrar vuelve a `index.php?q=Quantum` | Pasa |
| 22 | Idioma persistente | EN se mantiene al navegar | Pasa |
| 23 | Formulario traducido | Etiquetas y placeholders en inglés | Pasa |
| 24 | Tema persistente | Oscuro se mantiene al cambiar de página | Pasa |
| 25 | Sin errores JS | Consola sin errores durante todas las pruebas | Pasa |

## Pruebas de acceso a archivos privados (Apache)

| URL | Código |
|---|---|
| `/.env` | 403 |
| `/config/db.php` | 403 |
| `/sql/database.sql` | 403 |
| `/lang/es.php` | 403 |
| `/includes/security.php` | 403 |
| `/README.md` | 403 |
| `/reporte` (ruta limpia) | 200 |
| `/partidas` (ruta limpia) | 200 |

## Integridad de datos

- 100 equipos: 19 LoL, 12 Valorant, 21 CS2, 17 Dota 2, 10 Rocket League, 21 Fortnite.
- 163 partidas: 80 victorias, 61 derrotas, 22 empates.
- Al borrar un equipo con 3 partidas, el total de partidas bajó de 163 a 160 (ON DELETE CASCADE).
