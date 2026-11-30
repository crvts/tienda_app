<?php
require __DIR__ . '/config/database.php';

echo "<h2>Diagnóstico de conexión</h2>";
echo "Host: " . htmlspecialchars($_ENV['DB_HOST']) . "<br>";
echo "BD: " . htmlspecialchars($_ENV['DB_NAME']) . "<br>";
echo "Charset: " . $pdo->query("SELECT @@character_set_database")->fetchColumn() . "<br>";
echo "Estado: CONECTADO";
?>