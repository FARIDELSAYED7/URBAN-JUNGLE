<?php
/**
 * PDO connection factory.
 *
 * Defaults match the throwaway development instance documented in docs/setup.md.
 * Override with DB_HOST / DB_PORT / DB_NAME / DB_USER / DB_PASS / DB_SOCKET.
 */

declare(strict_types=1);

define('DB_HOST', (string) env_value('DB_HOST', '127.0.0.1'));
define('DB_PORT', (int) env_value('DB_PORT', '3306'));
define('DB_NAME', (string) env_value('DB_NAME', 'urban_jungle'));
define('DB_USER', (string) env_value('DB_USER', 'root'));
define('DB_PASS', (string) env_value('DB_PASS', ''));
define('DB_SOCKET', (string) env_value('DB_SOCKET', ''));

function db(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $socket = DB_SOCKET;
    $dsn = $socket !== ''
        ? sprintf('mysql:unix_socket=%s;dbname=%s;charset=utf8mb4', $socket, DB_NAME)
        : sprintf('mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4', DB_HOST, DB_PORT, DB_NAME);

    try {
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
    } catch (PDOException $exception) {
        error_log('Database connection failed: ' . $exception->getMessage());
        http_response_code(500);
        exit('The store is temporarily unavailable. Please try again shortly.');
    }

    return $pdo;
}
