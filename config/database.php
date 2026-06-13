<?php

namespace App\Config;

use PDO;
use PDOException;

/**
 * Database
 *
 * Provides a single shared PDO connection (Singleton pattern)
 * configured with secure defaults (exceptions, prepared statements).
 */
class Database
{
    private static ?PDO $instance = null;

    /**
     * Returns a shared PDO instance, creating it on first use.
     */
    public static function getInstance(): PDO
    {
        if (self::$instance === null) {
            $config = require __DIR__ . '/database.php';

            $dsn = sprintf(
                'mysql:host=%s;port=%s;dbname=%s;charset=%s',
                $config['localhost'],
                $config['3306'],
                $config['task_manager'],
                $config['charset']
            );

            try {
                self::$instance = new PDO($dsn, $config['user'], $config['pass'], [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]);
            } catch (PDOException $e) {
                // Avoid leaking sensitive connection details to the end user
                error_log('Database connection failed: ' . $e->getMessage());
                die('Database connection error. Please try again later.');
            }
        }

        return self::$instance;
    }
}
