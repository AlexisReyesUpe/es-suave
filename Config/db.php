<?php
// Configuración de la base de datos local
$host = 'localhost';
$db   = 'nuvila'; // <-- Pon aquí el nombre de tu BD en MySQL
$user = 'root';                        // <-- Tu usuario de MySQL (por defecto root)
$pass = '';                            // <-- Tu contraseña de MySQL (por defecto vacío en XAMPP)
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    throw new \PDOException($e->getMessage(), (int)$e->getCode());
}
?>