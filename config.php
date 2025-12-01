<?php
$host = "localhost";
$user = "root";
$password = ""; // Por defecto en XAMPP
$database = "sistema_empresarial";

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}
?>
