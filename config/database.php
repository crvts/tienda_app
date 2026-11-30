<?php
// Carga las variables de entorno desde .env
function cargarEnv($ruta) {
    if (!file_exists($ruta)) return;

    $lineas = file($ruta, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

    foreach ($lineas as $linea) {
        if (strpos(trim($linea), '#') === 0) continue;

        list($clave, $valor) = explode('=', $linea, 2);
        $_ENV[trim($clave)] = trim($valor);
    }
}

cargarEnv(__DIR__ . '/../.env');

// Parámetros de conexión
$host = $_ENV['DB_HOST'] ?? 'localhost';
$puerto = $_ENV['DB_PORT'] ?? '3306';
$nombre = $_ENV['DB_NAME'] ?? 'tienda_local';
$usuario = $_ENV['DB_USER'] ?? 'root';
$clave = $_ENV['DB_PASS'] ?? '';
$charset = $_ENV['DB_CHARSET'] ?? 'utf8mb4';

// DSN
$dsn = "mysql:host=$host;port=$puerto;dbname=$nombre;charset=$charset";

// Opciones de conexión
$opciones = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];

try {
    $pdo = new PDO($dsn, $usuario, $clave, $opciones);
} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}