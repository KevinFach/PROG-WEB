<!-- CONEXIÓN A LA BD -->

<?php 

$DB_HOST = '127.0.0.1';
$DB_NAME = 'stepone';
$DB_USER = 'root';
$DB_PASS = 'admin';
$DB_CHARSET = 'utf8mb4';


$dns = "mysql:host=$DB_HOST;dbname=$DB_NAME;charset=$DB_CHARSET";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
];

try {
    $pdo = new PDO($dns, $DB_USER, $DB_PASS, $options);
} catch (PDOException $e) {
    die("Error de conexión a la base de datos: " . $e->getMessage());
}


?>