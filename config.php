<?php
// config.php
$host = '192.168.3.3'; // IP de la PC principal, NO uses 'localhost'
$db   = 'sweet_spot_ecommerce';
$user = 'DESKTOP-S4DVH82'; // Crea un usuario en phpMyAdmin con permisos de red
$pass = '';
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
// Clave maestra para autorizar cambios críticos
define('CLAVE_AUTORIZACION', '3007');
?>