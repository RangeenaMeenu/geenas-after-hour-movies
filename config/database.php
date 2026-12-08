
<?php
declare(strict_types=1);

// Set the website timezone to Melbourne.
date_default_timezone_set('Australia/Melbourne');

// Database connection details.
$dbHost = 'localhost';
$dbName = 'bubbleme_geenas_movies';
$dbUser = 'bubbleme_geenas_user';
$dbPass = 'rangeenameenu';

try {
    $pdo = new PDO(
        "mysql:host={$dbHost};dbname={$dbName};charset=utf8mb4",
        $dbUser,
        $dbPass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );

} catch (PDOException $e) {
    error_log($e->getMessage());

    http_response_code(500);
    exit('Database connection failed. Please check the database configuration.');
}
