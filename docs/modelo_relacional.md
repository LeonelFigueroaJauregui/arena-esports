# Modelo relacional

## Diagrama

```mermaid
erDiagram
    EQUIPOS ||--o{ PARTIDAS : "juega (relación identificadora)"
    EQUIPOS {
        INT equipo_id PK "AUTO_INCREMENT"
        VARCHAR nombre UK
        VARCHAR tag UK
        ENUM juego
        ENUM region
        VARCHAR capitan
        VARCHAR correo_contacto
        DATE fecha_fundacion
        TINYINT num_jugadores
        SMALLINT ranking_elo
        DECIMAL presupuesto_usd
        ENUM estado
        TEXT descripcion
        DATETIME creado_en
        DATETIME actualizado_en
    }
    PARTIDAS {
        INT equipo_id PK,FK
        SMALLINT num_partida PK "discriminador"
        VARCHAR torneo
        VARCHAR rival
        DATE fecha_partida
        ENUM resultado
        SMALLINT puntos_favor
        SMALLINT puntos_contra
        SMALLINT duracion_min
        DECIMAL premio_usd
        VARCHAR notas
    }
```

## Modelo textual

**equipos** (<u>equipo_id</u>, nombre, tag, juego, region, capitan, correo_contacto, fecha_fundacion, num_jugadores, ranking_elo, presupuesto_usd, estado, descripcion, creado_en, actualizado_en)

**partidas** (<u>equipo_id</u>, <u>num_partida</u>, torneo, rival, fecha_partida, resultado, puntos_favor, puntos_contra, duracion_min, premio_usd, notas)
- `equipo_id` → `equipos.equipo_id` (ON DELETE CASCADE, ON UPDATE CASCADE)

## Por qué `partidas` es una entidad débil

- No tiene un identificador propio: una partida se identifica como "la partida **n** del equipo **X**".
- Su llave primaria es compuesta: `equipo_id` (llave foránea de la entidad fuerte) + `num_partida` (discriminador que empieza en 1 para cada equipo).
- Depende existencialmente de `equipos`: si se borra el equipo, sus partidas se borran solas (`ON DELETE CASCADE`). Si cambiara el `equipo_id`, se actualizaría en sus partidas (`ON UPDATE CASCADE`).
- Por eso la relación es **identificadora**: la llave del padre forma parte de la llave del hijo.

## Cardinalidad

Un equipo tiene **0 a N** partidas; cada partida pertenece a **exactamente 1** equipo.

## Atributos y tipos

### equipos (entidad fuerte, 100 registros)

| Campo | Tipo | Restricciones | Motivo del tipo |
|---|---|---|---|
| equipo_id | INT UNSIGNED | PK, AUTO_INCREMENT | Identificador generado |
| nombre | VARCHAR(60) | NOT NULL, UNIQUE | Texto corto, no se repite |
| tag | VARCHAR(5) | NOT NULL, UNIQUE | Abreviatura de 2 a 5 caracteres |
| juego | ENUM(6 juegos) | NOT NULL | Catálogo cerrado |
| region | ENUM(6 regiones) | NOT NULL | Catálogo cerrado |
| capitan | VARCHAR(60) | NOT NULL | Nombre y apodo |
| correo_contacto | VARCHAR(120) | NOT NULL | Correo electrónico |
| fecha_fundacion | DATE | NOT NULL | Solo fecha |
| num_jugadores | TINYINT UNSIGNED | NOT NULL, CHECK 1–10 | Número pequeño |
| ranking_elo | SMALLINT UNSIGNED | NOT NULL, CHECK 0–4000 | Puntuación entera |
| presupuesto_usd | DECIMAL(10,2) | NOT NULL, CHECK ≥ 0 | Dinero exacto, sin errores de redondeo |
| estado | ENUM('activo','inactivo','suspendido') | NOT NULL | Catálogo cerrado |
| descripcion | TEXT | NULL | Texto largo opcional |
| creado_en / actualizado_en | DATETIME | automáticos | Auditoría |

### partidas (entidad débil, 163 registros en 45 equipos)

| Campo | Tipo | Restricciones |
|---|---|---|
| equipo_id | INT UNSIGNED | PK, FK → equipos |
| num_partida | SMALLINT UNSIGNED | PK (discriminador) |
| torneo | VARCHAR(80) | NOT NULL |
| rival | VARCHAR(60) | NOT NULL |
| fecha_partida | DATE | NOT NULL |
| resultado | ENUM('victoria','derrota','empate') | NOT NULL |
| puntos_favor / puntos_contra | SMALLINT UNSIGNED | NOT NULL |
| duracion_min | SMALLINT UNSIGNED | NOT NULL, CHECK 1–300 |
| premio_usd | DECIMAL(10,2) | NOT NULL, CHECK ≥ 0 |
| notas | VARCHAR(255) | NULL |

## Cómo se genera `num_partida`

Dentro de una transacción en `entidad_debil.php`:

```sql
SELECT COALESCE(MAX(num_partida), 0) + 1 FROM partidas WHERE equipo_id = ? FOR UPDATE;
INSERT INTO partidas (equipo_id, num_partida, ...) VALUES (?, <ese número>, ...);
```

`FOR UPDATE` bloquea las partidas de ese equipo hasta el `COMMIT`, así dos altas al mismo tiempo no pueden tomar el mismo número.
