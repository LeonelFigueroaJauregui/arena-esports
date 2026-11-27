# ArenaGG · Gestión de torneos de e-sports

Aplicación web CRUD para administrar **equipos de e-sports** y el **historial de partidas** de cada equipo.
Proyecto del reto *"Del prompt a una aplicación web funcional"* (Bases de datos · CUAltos).

| | |
|---|---|
| **Problemática** | Los organizadores de torneos llevan el registro de equipos y resultados en hojas sueltas: se duplican equipos, se pierden partidas y no hay estadísticas confiables. ArenaGG centraliza esa información. |
| **Stack** | HTML5 · CSS3 · Bootstrap 5.3 · Bootstrap Icons · JavaScript (ES6) · PHP 8 (PDO) · MySQL 8 / MariaDB · Apache 2.4 |
| **Entidad fuerte** | `equipos` — 100 registros, formulario de 12 campos |
| **Entidad débil** | `partidas` — 163 registros, llave primaria compuesta `(equipo_id, num_partida)` |
| **Herramienta de IA** | Claude (Anthropic), ver [`docs/prompts.md`](docs/prompts.md) |

## Funcionalidades

- **CRUD completo** de equipos y de partidas, con modal de confirmación antes de borrar.
- **Búsqueda** por texto en varias columnas + **filtros** (juego, región, estado, resultado, rango de fechas) + **orden**.
- **Paginación** de 10 registros que conserva búsqueda, filtros, idioma y tema.
- **Reporte con JOIN** (`reporte_join.php`): `INNER JOIN` o `LEFT JOIN` entre equipos y partidas con victorias, derrotas, % de victorias, premios y última partida. Muestra la consulta SQL ejecutada.
- **Notificaciones** de éxito, error, advertencia e información (toasts de Bootstrap).
- **Tema claro / oscuro** persistente (cookie + `localStorage`, sin parpadeo al recargar).
- **Español / Inglés** con diccionarios `lang/es.php` y `lang/en.php` (persisten en sesión y cookie).
- **Seguridad:** consultas preparadas PDO, escape XSS, token CSRF, validación en cliente y servidor, credenciales en `.env` y carpetas privadas bloqueadas con `.htaccess`.

## Estructura

```
arena-esports/
├── .htaccess              # sin listado de carpetas, bloquea .env/.sql/.md, cabeceras de seguridad, rutas limpias
├── .env.example           # plantilla de credenciales (copiar a .env)
├── index.php              # listado de equipos: búsqueda, filtros, orden y paginación
├── crear.php              # alta de equipo (formulario de 12 campos)
├── editar.php             # edición de equipo
├── eliminar.php           # baja de equipo (solo POST + CSRF; borra sus partidas en cascada)
├── entidad_debil.php      # CRUD de partidas (entidad débil)
├── reporte_join.php       # reporte INNER/LEFT JOIN con métricas
├── config/                # (privada) config.php lee .env, db.php crea la conexión PDO
├── includes/              # (privada) bootstrap, seguridad, funciones, header, footer, formulario
├── lang/                  # (privada) es.php, en.php
├── assets/css/styles.css  # identidad visual y variables de tema
├── assets/js/app.js       # tema, validación en tiempo real, modal y toasts
├── sql/database.sql       # (privada) estructura + 100 equipos + 163 partidas
└── docs/                  # prompts, modelo relacional, pruebas y guía de defensa
```

## Instalación en Ubuntu (Apache + PHP + MySQL)

1. Instala lo necesario (si ya tienes MySQL, apt lo deja como está):
   ```bash
   sudo apt update
   sudo apt install apache2 php libapache2-mod-php php-mysql php-mbstring mysql-server
   sudo a2enmod rewrite headers
   ```
2. Copia el proyecto a Apache:
   ```bash
   sudo cp -r arena-esports /var/www/html/arena
   sudo chown -R www-data:www-data /var/www/html/arena
   ```
3. Permite que Apache lea los `.htaccess`. Edita `/etc/apache2/apache2.conf`, busca el bloque `<Directory /var/www/>` y cambia `AllowOverride None` por `AllowOverride All`. Luego:
   ```bash
   sudo systemctl restart apache2
   ```
4. Crea la base de datos y el usuario de la aplicación:
   ```bash
   sudo mysql < /var/www/html/arena/sql/database.sql
   sudo mysql -e "CREATE USER 'arena_app'@'localhost' IDENTIFIED BY 'CambiaEstaClave_2026';
                  GRANT SELECT, INSERT, UPDATE, DELETE ON arena_esports.* TO 'arena_app'@'localhost';"
   ```
5. Crea el archivo de credenciales:
   ```bash
   sudo cp /var/www/html/arena/.env.example /var/www/html/arena/.env
   sudo nano /var/www/html/arena/.env      # pon la misma contraseña del paso 4
   ```
6. Abre <http://localhost/arena/>.

## Instalación en XAMPP (Windows / macOS / Linux)

1. Copia la carpeta a `htdocs/arena` y arranca **Apache** y **MySQL** desde el panel de XAMPP.
2. En phpMyAdmin → **Importar** → elige `sql/database.sql`.
3. Copia `.env.example` como `.env` y deja `DB_USER=root` y `DB_PASS=` (vacío) si usas el usuario por defecto de XAMPP.
4. Abre <http://localhost/arena/>. XAMPP ya trae `mod_rewrite` y `AllowOverride All`.

> Bootstrap, Bootstrap Icons y las fuentes se cargan desde CDN, así que la computadora necesita internet para verse con estilos.

## Cómo probar cada requisito

| Requisito | Dónde probarlo |
|---|---|
| Crear | **Nuevo equipo** (12 campos) · en un equipo, **Registrar partida** |
| Leer / buscar / filtrar / paginar | **Equipos** y **Partidas**: escribe en *Buscar*, elige filtros y cambia de página |
| Actualizar | Botón lápiz en cualquier fila |
| Eliminar con confirmación | Botón de bote de basura → modal → *Eliminar* |
| Validación | Deja campos vacíos o pon "derrota" con marcador 13–9 |
| Mensajes | Aparecen arriba a la derecha tras cada operación |
| JOIN | **Reporte JOIN** → cambia entre INNER y LEFT, abre *Ver la consulta SQL* |
| Tema | Botón de luna / sol en la barra |
| Idioma | Botones **ES / EN** en la barra |
| Seguridad | Ver [`docs/pruebas.md`](docs/pruebas.md) |

## Documentación

- [`docs/prompts.md`](docs/prompts.md) — prompt maestro: versión inicial, 3 iteraciones y versión final.
- [`docs/modelo_relacional.md`](docs/modelo_relacional.md) — entidades, atributos, llaves y relaciones.
- [`docs/pruebas.md`](docs/pruebas.md) — pruebas funcionales y de seguridad.
- [`docs/defensa.md`](docs/defensa.md) — explicación del JOIN, el token CSRF y la relación identificadora.
- [`CHANGELOG.md`](CHANGELOG.md) — historial de cambios.
- [`docs/ArenaGG_Evidencia_Interfaces.pdf`](docs/ArenaGG_Evidencia_Interfaces.pdf) — capturas de cada interfaz en funcionamiento.
