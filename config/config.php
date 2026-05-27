<?php
$host = 'localhost';
$db   = 'collectors_app_db';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

define('JWT_SECRET', 'o_cheie_foarte_secreta_si_lunga_de_schimbat_in_productie');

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