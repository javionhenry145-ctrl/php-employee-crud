<?php

declare(strict_types=1);

/**
 * Creates and reuses a single PDO connection for the request.
 */
final class Database
{
    private static ?PDO $connection = null;

    public static function connection(): PDO
    {
        if (self::$connection instanceof PDO) {
            return self::$connection;
        }

        $host = (string) env('DB_HOST', '127.0.0.1');
        $port = (string) env('DB_PORT', '3306');
        $database = (string) env('DB_DATABASE', 'employee_crud');
        $username = (string) env('DB_USERNAME', 'root');
        $password = (string) env('DB_PASSWORD', '');

        $dsn = sprintf(
            'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
            $host,
            $port,
            $database
        );

        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
            PDO::ATTR_TIMEOUT => 10,
        ];

        $sslCa = env('DB_SSL_CA');

        if (is_string($sslCa) && $sslCa !== '') {
            if (!is_file($sslCa)) {
                throw new RuntimeException('The configured database CA certificate could not be found.');
            }

            $options[PDO::MYSQL_ATTR_SSL_CA] = $sslCa;
            $options[PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT] = (bool) env('DB_SSL_VERIFY', true);
        }

        try {
            self::$connection = new PDO($dsn, $username, $password, $options);
        } catch (PDOException $exception) {
            error_log('Database connection failed: ' . $exception->getMessage());

            http_response_code(500);

            if ((string) env('APP_ENV', 'production') === 'production') {
                exit('We could not connect to the database. Please try again later.');
            }

            exit('Database connection failed: ' . e($exception->getMessage()));
        }

        return self::$connection;
    }
}
