<?php
$host = "localhost";
$db   = "test_daromc";
$user = "daromc"; // Cambia esto si tienes usuario
$pass = "daromc";     // Cambia esto si tienes contraseña
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
     $pdo = new PDO($dsn, $user, $pass, $options);
     // echo "CONEXIÓN EXITOSA"; // Descomenta esto para probar en el navegador
} catch (\PDOException $e) {
     echo "ERROR DE CONEXIÓN: " . $e->getMessage();
     exit;
}
?>
