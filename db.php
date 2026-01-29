<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';

/**
 * Devuelve instancia PDO singleton.
 */
function db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        try {
            $pdo = new PDO(DB_DSN, DB_USER, DB_PASS, PDO_OPTIONS);
        } catch (PDOException $e) {
            // Lanza una excepción con mensaje claro (no mostrar en producción)
            throw new RuntimeException('Error conectando a la base de datos: ' . $e->getMessage());
        }
    }
    return $pdo;
}