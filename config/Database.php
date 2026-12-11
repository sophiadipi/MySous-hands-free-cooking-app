<?php
/*******************************************************************************
 * COMP 3451 Project Phase 4
 * Sophia DiPietro
 * November 21, 2026
 *
 * MySous - View
 *
 * Database.php
 *
 * This file manages the shared PDO database connection and displays the
 * database error view if a connection cannot be established.
 *
 ******************************************************************************/

class Database {
    private static $db;
    
    private function __construct() {}
    
    public static function getDB() {
        if (!isset(self::$db)) {
            try {
                self::$db = new PDO(
                    getenv('MYSOUS_DSN') ?: 'mysql:host=localhost;dbname=mysous;charset=utf8mb4',
                    getenv('MYSOUS_DB_USER') ?: 'root',
                    getenv('MYSOUS_DB_PASSWORD') ?: ''
                );
            } catch (PDOException $e) {
                error_log((string) $e);
                http_response_code(500);
                $errorMessage = 'The database connection could not be established.';
                require __DIR__ . '/../app/view/databaseError.php';
                exit();
            }
        }
        return self::$db;
    }
}
?>