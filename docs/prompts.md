# Ingeniería de prompts · Prompt maestro e iteraciones

- **Herramienta utilizada:** Claude (Anthropic), en la app de Claude, con acceso a un entorno Linux con Apache, PHP 8.3 y MariaDB para ejecutar y probar el código generado.
- **Temática:** gestión de torneos de e-sports (equipos y partidas).
- **Método:** se partió de una plantilla de prompt con rol, contexto, objetivo, stack, base de datos, requerimientos, diseño, seguridad, formato de entrega y criterios de aceptación. Se hicieron 3 iteraciones: en cada una se ejecutó el resultado en Apache, se anotaron los errores y omisiones y se ajustó el prompt.

---

## Versión inicial (v1)

> Plantilla base con la temática y la problemática ya llenas. Las secciones no cambiadas respecto a la plantilla se resumen entre corchetes.

```text
# ROL Y PERFIL TÉCNICO
Actúa como un Arquitecto de Software Full-Stack Senior y Especialista en Ciberseguridad Web. Tu especialidad
es desarrollar aplicaciones web limpias, modulares, altamente seguras y listas para producción utilizando
arquitecturas LAMP y Bootstrap 5, aplicando buenas prácticas de UX/UI e internacionalización.

# CONTEXTO Y OBJETIVO DEL PROYECTO
Proyecto académico ("Reto: Del prompt a una aplicación web funcional"): aplicación web CRUD completa,
robusta y visualmente profesional.
- Temática seleccionada: GESTIÓN DE TORNEOS DE E-SPORTS Y EQUIPOS
- Problemática a resolver: Administrar el registro de equipos participantes y el historial de partidas
  de cada equipo de forma centralizada.
- Objetivo: Generar el código fuente completo y funcional, su script SQL poblado y documentación técnica.

# STACK TECNOLÓGICO OBLIGATORIO
[HTML5, CSS3, JavaScript ES6, Bootstrap 5.3 e Icons por CDN; PHP 8 con PDO; MySQL/MariaDB InnoDB
utf8mb4_unicode_ci; Apache con .htaccess]

# ARQUITECTURA Y REQUERIMIENTOS DE BASE DE DATOS
1. Entidad fuerte principal y entidad débil con PK compuesta (FK + discriminador) y
   ON DELETE CASCADE ON UPDATE CASCADE.
2. La entidad fuerte con al menos 8 campos de distintos tipos, sin contar la PK.
3. 100+ registros en la entidad fuerte y 50+ en la débil, sin truncar los INSERT.

# REQUERIMIENTOS FUNCIONALES
[CRUD de ambas entidades, modal de confirmación, búsqueda + 2 filtros, paginación que conserve filtros,
idioma y tema, vista con INNER/LEFT JOIN con métricas, alertas de éxito/error/advertencia]

# DISEÑO, INTERFAZ E INTERNACIONALIZACIÓN
[Responsivo, navbar, tablas responsivas, iconos; tema claro/oscuro con data-bs-theme persistente;
ES/EN con lang/es.php y lang/en.php en sesión o cookie]

# RESTRICCIONES TÉCNICAS Y DE SEGURIDAD
[PDO preparado, htmlspecialchars, token CSRF en sesión, validación cliente + servidor,
credenciales en config/db.php protegido con .htaccess y .env.example]

# FORMATO DE ENTREGA
[Árbol de carpetas, SQL, configuración/seguridad/idiomas, PHP, CSS/JS, README.md]

# CRITERIOS DE ACEPTACIÓN
[Sin archivos incompletos ni TODO, rutas coherentes, SQL ejecutable sin errores de FK]
```

---

## Iteración 1 · Base de datos y estructura

**Se pidió:** el diseño de la base de datos, el script SQL con los registros y la estructura del proyecto.

**Resultado obtenido**
- `sql/database.sql` con `equipos` (12 campos además de la PK) y `partidas` (PK `equipo_id + num_partida`).
- 100 equipos y 163 partidas repartidas en 45 equipos, con datos variados (6 juegos, 6 regiones, 3 estados).
- El script se ejecutó completo en MariaDB sin errores. Se probó la cascada: al borrar un equipo con 3 partidas, el total bajó de 163 a 160.

**Errores y omisiones detectados en el prompt v1**
1. No decía **cómo generar el discriminador** `num_partida`. Si dos usuarios registran una partida del mismo equipo a la vez, ambos podrían calcular el mismo número.
2. No pedía **coherencia entre resultado y marcador**, así que se podía guardar una "victoria" 3–10.
3. No especificaba **nombres de tablas y campos**, lo que hace que cada respuesta de la IA invente un modelo distinto.
4. No decía si los **valores de catálogo** (estados, resultados, regiones) también se traducen al cambiar de idioma.

**Cambios para v2**

```text
+ Entidad fuerte `equipos`: nombre (UNIQUE), tag (UNIQUE, 2–5 caracteres), juego ENUM, region ENUM,
  capitan, correo_contacto, fecha_fundacion DATE, num_jugadores (1–10), ranking_elo (0–4000),
  presupuesto_usd DECIMAL(10,2), estado ENUM('activo','inactivo','suspendido'), descripcion TEXT.
+ Entidad débil `partidas`: PK (equipo_id, num_partida); torneo, rival, fecha_partida, resultado ENUM,
  puntos_favor, puntos_contra, duracion_min, premio_usd, notas.
+ Calcula num_partida como MAX+1 por equipo dentro de una transacción con SELECT ... FOR UPDATE.
+ Valida en cliente y servidor que el resultado coincida con el marcador
  (victoria: a favor > en contra; derrota: <; empate: =).
+ Traduce también los valores ENUM y las regiones; en la BD se guardan siempre en español.
```

---

## Iteración 2 · CRUD, búsqueda, JOIN y seguridad

**Se pidió (prompt v2):** el backend PHP con PDO, CSRF, paginación, búsqueda y filtros y la vista con JOIN.

**Resultado obtenido**
- `index.php`, `crear.php`, `editar.php`, `eliminar.php`, `entidad_debil.php` y `reporte_join.php` con consultas preparadas, token CSRF en todos los POST, escape XSS y validación doble.
- Se probó en Apache 2.4 + PHP 8.3 + MariaDB con 25 pruebas automáticas en navegador (ver [`pruebas.md`](pruebas.md)).

**Errores encontrados al probar**
1. **`reporte_join.php` devolvía error 500 en MariaDB**: `Reference 'pct_victorias' not supported (reference to group function)`. La consulta ordenaba con `ORDER BY pct_victorias IS NULL, ...`, y MariaDB no permite usar un alias de una función agregada dentro de una expresión.
   **Corrección:** `ORDER BY pct_victorias DESC, ...`. En orden descendente los `NULL` (equipos sin partidas en el LEFT JOIN) ya quedan al final.
2. **El modal de eliminar no se abría** en un equipo sin acceso al CDN de Bootstrap: todo el JavaScript de Bootstrap depende de internet.
   **Corrección:** se documentó en el README que la app necesita internet para cargar Bootstrap, y el prompt v3 exige versiones fijas con `integrity` (SRI) en los recursos del CDN.

**Omisión del prompt v2 detectada al revisar**
- El prompt solo pedía conservar los filtros **al paginar**, no **después de borrar**. Se agregó que el modal envíe la URL actual en un campo `back`, y que el servidor solo acepte rutas internas (`index.php?...` o `entidad_debil.php?...`) para evitar redirecciones abiertas. La prueba 21 lo verifica.

**Cambios para v3**

```text
+ La consulta debe funcionar igual en MySQL 8 y en MariaDB 10.6+: no usar alias de funciones
  agregadas dentro de expresiones del ORDER BY.
+ Después de crear, editar o eliminar, regresa a la misma página con los mismos filtros.
  Valida que la URL de regreso sea interna.
+ Incluye integrity (SRI) en los recursos de CDN y advierte en el README que se requiere internet.
+ En el reporte JOIN permite elegir INNER JOIN o LEFT JOIN y muestra la consulta SQL ejecutada.
```

---

## Iteración 3 · Interfaz, tema oscuro, idiomas y documentación

**Se pidió (prompt v3):** refinar la identidad visual, asegurar la persistencia de tema e idioma y generar el README.

**Resultado obtenido**
- Identidad visual de e-sports (morado neón y cian, tipografía Rajdhani para títulos), tarjetas de estadísticas y etiquetas por juego.
- Tema claro/oscuro: PHP lee la cookie `theme` y escribe `data-bs-theme` en el `<html>` antes de mandar la página, así no hay parpadeo.
- Idioma ES/EN en sesión y cookie; los enlaces de idioma conservan la página y los filtros actuales.
- README con instalación en Ubuntu y XAMPP, más los documentos de modelo, pruebas y defensa.

**Error detectado en la revisión visual**
- En **tema oscuro**, las etiquetas de juego casi no se distinguían del fondo de la tabla (capturas de `reporte_join.php`). **Corrección:** borde con el color primario.

**Mejoras pedidas explícitamente en v3**
- En **móvil** la tabla de equipos tiene 10 columnas: se ocultan las secundarias en pantallas pequeñas (`d-none d-md-table-cell`) y la tabla se desplaza dentro de `table-responsive`.
- Fechas en formato local: `dd/mm/aaaa` en español y `Mon d, yyyy` en inglés.

---

## Versión final (v3)

```text
# ROL Y PERFIL TÉCNICO
Actúa como un Arquitecto de Software Full-Stack Senior y Especialista en Ciberseguridad Web, experto en
LAMP (Apache, MySQL/MariaDB, PHP 8) y Bootstrap 5, con buenas prácticas de UX/UI e internacionalización.

# CONTEXTO Y OBJETIVO
Proyecto académico "Reto: Del prompt a una aplicación web funcional".
- Temática: ArenaGG, gestión de torneos de e-sports.
- Problemática: los organizadores registran equipos y resultados en hojas sueltas; se duplican equipos,
  se pierden partidas y no hay estadísticas confiables.
- Objetivo: código fuente completo y funcional, script SQL poblado y documentación técnica.

# STACK OBLIGATORIO
- Frontend: HTML5 semántico, CSS3 con variables propias, JavaScript ES6 sin frameworks, Bootstrap 5.3.3
  y Bootstrap Icons 1.11.3 por CDN con atributo integrity (SRI).
- Backend: PHP 8 nativo con PDO (ATTR_EMULATE_PREPARES = false, ERRMODE_EXCEPTION).
- Base de datos: MySQL 8 o MariaDB 10.6+, InnoDB, utf8mb4_unicode_ci. Todo el SQL debe funcionar igual en
  ambos motores; no uses alias de funciones agregadas dentro de expresiones del ORDER BY.
- Servidor: Apache 2.4 con .htaccess (sin listado de carpetas, bloqueo de .env/.sql/.md, cabeceras de
  seguridad y rutas limpias /reporte y /partidas).

# BASE DE DATOS
1. Entidad fuerte `equipos` (equipo_id INT UNSIGNED AUTO_INCREMENT PK):
   nombre VARCHAR(60) UNIQUE, tag VARCHAR(5) UNIQUE, juego ENUM(League of Legends, Valorant,
   Counter-Strike 2, Dota 2, Rocket League, Fortnite), region ENUM(LATAM Norte, LATAM Sur, Norteamérica,
   Europa, Asia, Brasil), capitan VARCHAR(60), correo_contacto VARCHAR(120), fecha_fundacion DATE,
   num_jugadores TINYINT (CHECK 1–10), ranking_elo SMALLINT (CHECK 0–4000), presupuesto_usd
   DECIMAL(10,2) (CHECK ≥ 0), estado ENUM('activo','inactivo','suspendido'), descripcion TEXT NULL,
   creado_en y actualizado_en automáticos.
2. Entidad débil `partidas` con relación identificadora: PK (equipo_id, num_partida); FK equipo_id →
   equipos ON DELETE CASCADE ON UPDATE CASCADE; torneo, rival, fecha_partida DATE, resultado
   ENUM('victoria','derrota','empate'), puntos_favor, puntos_contra, duracion_min (CHECK 1–300),
   premio_usd DECIMAL(10,2), notas VARCHAR(255) NULL.
3. num_partida = MAX+1 del equipo, calculado en una transacción con SELECT ... FOR UPDATE.
4. Datos: 100 equipos y al menos 150 partidas repartidas en al menos 40 equipos, ficticios, variados y
   coherentes (marcador acorde al resultado y al juego). Escribe todos los INSERT completos.

# REQUERIMIENTOS FUNCIONALES
1. CRUD completo de equipos (formulario de 12 campos en 3 secciones) y de partidas.
2. Eliminación con modal de Bootstrap; avisar si se borrarán partidas en cascada.
3. Búsqueda por texto en nombre, tag, capitán y correo + filtros por juego, región y estado + orden.
   En partidas: búsqueda por torneo, rival o equipo + filtros por resultado, juego y rango de fechas.
4. Paginación de 10 registros que conserve búsqueda, filtros, orden, idioma y tema.
5. Después de crear, editar o eliminar, volver a la misma página con los mismos filtros
   (validar que la URL de regreso sea interna).
6. reporte_join.php: INNER JOIN o LEFT JOIN (a elegir) entre equipos y partidas con partidas jugadas,
   victorias, derrotas, empates, % de victorias, premios y última partida; tarjetas con totales;
   filtros por juego y región; paginación; mostrar la consulta SQL ejecutada.
7. Notificaciones (toasts) de éxito, error, advertencia e información con patrón POST/Redirect/GET.
8. Validar que el resultado coincida con el marcador (cliente y servidor).

# DISEÑO E INTERNACIONALIZACIÓN
1. Identidad de e-sports: morado neón + cian, títulos en Rajdhani, tarjetas de estadísticas, etiquetas
   de tag y de juego, iconos en cada acción. Responsivo: ocultar columnas secundarias en móvil.
2. Tema claro (principal) y oscuro con data-bs-theme y variables CSS. Guardar en localStorage y en
   cookie; PHP escribe el tema en <html> para que no haya parpadeo al recargar.
3. ES/EN con lang/es.php y lang/en.php, en sesión y cookie. Traducir menús, títulos, etiquetas,
   placeholders, encabezados, botones, modal, mensajes, validaciones y valores de catálogo.
   Fechas en formato local (dd/mm/aaaa o Mon d, yyyy).

# SEGURIDAD
1. Solo consultas preparadas, incluso en buscador, filtros y orden (el orden se elige de una lista
   cerrada, nunca se concatena lo que manda el usuario).
2. Escapar toda salida con htmlspecialchars(ENT_QUOTES, 'UTF-8').
3. Token CSRF en $_SESSION, en todos los formularios POST, comparado con hash_equals.
4. Validación en cliente (HTML5 + JS en tiempo real) y en servidor antes de tocar la BD.
5. Credenciales en .env (fuera del repositorio) leídas por config/config.php; config/, includes/,
   lang/, sql/ y docs/ bloqueadas con .htaccess; .env.example como plantilla.
6. Cookie de sesión HttpOnly y SameSite=Lax; no mostrar errores de PHP en producción.

# FORMATO DE ENTREGA
1. Árbol de carpetas. 2. Modelo relacional y database.sql. 3. .htaccess, config, seguridad e idiomas.
4. PHP: index, crear, editar, eliminar, entidad_debil, reporte_join, header, footer.
5. styles.css y app.js. 6. README.md con instalación en Ubuntu y XAMPP y tabla de cómo probar cada requisito.

# CRITERIOS DE ACEPTACIÓN
- Sin archivos incompletos ni // TODO.
- Rutas entre archivos coherentes con la estructura.
- El SQL se ejecuta de principio a fin sin errores en MySQL 8 y MariaDB.
- Cada requisito se puede demostrar desde la interfaz.
```
