<?php
/**
 * Configuración de Base de Datos - PostgreSQL
 * Ecommerce PHP
 * 
 * MODO MOCK: La conexión a DB está comentada.
 * Para activar PostgreSQL, cambia DB_MOCK a false y descomenta la conexión PDO.
 */

define('DB_HOST', 'localhost');
define('DB_PORT', '5432');
define('DB_NAME', 'ecommerce');
define('DB_USER', 'postgres');
define('DB_PASS', 'postgres');

// ====================================================
// MODO MOCK - Cambiar a false cuando conectes la DB
// ====================================================
define('DB_MOCK', true);

/**
 * Clase Database - Singleton para conexión PDO
 */
class Database
{
    private static ?Database $instance = null;
    private ?PDO $connection = null;

    private function __construct()
    {
        if (DB_MOCK) {
            // --- CONEXIÓN COMENTADA (modo mock) ---
            // La app funciona con datos de ejemplo sin PostgreSQL
            return;
        }

        /*
        // --- DESCOMENTAR PARA CONECTAR A POSTGRESQL ---
        try {
            $dsn = sprintf(
                "pgsql:host=%s;port=%s;dbname=%s",
                DB_HOST, DB_PORT, DB_NAME
            );

            $this->connection = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        } catch (PDOException $e) {
            die("Error de conexión a la base de datos: " . $e->getMessage());
        }
        */
    }

    /**
     * Obtener instancia única de Database
     */
    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Obtener conexión PDO (null en modo mock)
     */
    public function getConnection(): ?PDO
    {
        return $this->connection;
    }

    /**
     * Verificar si estamos en modo mock
     */
    public static function isMock(): bool
    {
        return DB_MOCK;
    }

    // Evitar clonación
    private function __clone() {}
}
