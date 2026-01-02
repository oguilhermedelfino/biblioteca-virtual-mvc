<?php
$host = 'localhost';
$db   = 'sistema_biblioteca_db'; 
$user = 'postgres'; 
$pass = ''; // SENHA DO POSTGRESQL
$port = ''; // PORTA DO POSTGRESQL 

$dsn = "pgsql:host=$host;port=$port;dbname=$db;";

try {
    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
} catch (\PDOException $e) {
    throw new \PDOException($e->getMessage(), (int)$e->getCode());
}
?>