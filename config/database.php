<?php

declare(strict_types=1);

if (!defined('ROOT_PATH')) {
    require_once dirname(__DIR__) . '/bootstrap/app.php';
}

$DB_HOST = env_value('DB_HOST', 'localhost');
$DB_PORT = (int) env_value('DB_PORT', 3306);
$DB_NAME = env_value('DB_NAME', '');
$DB_USER = env_value('DB_USER', 'root');
$DB_PASS = env_value('DB_PASS', '');

mysqli_report(MYSQLI_REPORT_OFF);
$conn = @new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME, $DB_PORT);

if ($conn->connect_error) {
    http_response_code(500);
    exit('Error de conexión a la base de datos. Verifica el archivo .env y que hayas importado database/schema.sql');
}

$conn->set_charset('utf8mb4');
