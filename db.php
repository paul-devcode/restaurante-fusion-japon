<?php
// Valores por defecto de XAMPP. En un servidor real se definen como variables de entorno.
$servername = getenv('DB_HOST') ?: 'localhost';
$username   = getenv('DB_USER') ?: 'root';
$password   = getenv('DB_PASSWORD') ?: '';
$dbname     = getenv('DB_NAME') ?: 'restaurante_db';

date_default_timezone_set('Europe/Madrid');
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = new mysqli($servername, $username, $password, $dbname);
    // Esto asegura que las tildes y ñ se vean bien
    $conn->set_charset("utf8mb4");
} catch (mysqli_sql_exception $ex) {
    error_log($ex->getMessage());
    http_response_code(500);
    exit("No se ha podido conectar con la base de datos.");
}

// Escapa el texto antes de mostrarlo en HTML
function e($texto) {
    return htmlspecialchars((string) $texto, ENT_QUOTES, 'UTF-8');
}
