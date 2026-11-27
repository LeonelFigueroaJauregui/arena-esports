<?php
/**
 * Conexión única a MySQL/MariaDB con PDO.
 * - ERRMODE_EXCEPTION: los errores se lanzan como excepciones.
 * - EMULATE_PREPARES = false: el servidor prepara las consultas de verdad
 *   (los parámetros nunca se mezclan con el texto SQL → sin inyección SQL).
 */
declare(strict_types=1);

require_once __DIR__ . '/config.php';

function db(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        $dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4', DB_HOST, DB_PORT, DB_NAME);
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
    }
    return $pdo;
}
