<?php
session_start();
if(!isset($_SESSION['username'])){
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - Proyecto Banco</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
    <h2>Bienvenido, <?php echo $_SESSION['username']; ?></h2>
    <p>Rol: <?php echo $_SESSION['role']; ?></p>

    <div class="list-group">
        <a href="accounts.php" class="list-group-item list-group-item-action">Cuentas</a>
        <a href="transactions.php" class="list-group-item list-group-item-action">Transacciones</a>
        <a href="logout.php" class="list-group-item list-group-item-action text-danger">Cerrar sesión</a>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
