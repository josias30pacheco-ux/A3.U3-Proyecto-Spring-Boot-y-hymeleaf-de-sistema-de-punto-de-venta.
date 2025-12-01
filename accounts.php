<?php
session_start();
if(!isset($_SESSION['username'])){
    header("Location: index.php");
    exit;
}
include "config.php";

if(isset($_POST['add_account'])){
    $account_number = $_POST['account_number'];
    $account_type = $_POST['account_type'];
    $owner_name = $_POST['owner_name'];
    $balance = $_POST['balance'];

    $stmt = $conn->prepare("INSERT INTO accounts (account_number, account_type, owner_name, balance) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("sssd", $account_number, $account_type, $owner_name, $balance);
    $stmt->execute();
    $stmt->close();
}

$result = $conn->query("SELECT * FROM accounts");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Cuentas - Proyecto Banco</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
    <h2>Gestión de Cuentas</h2>
    <p><a href="dashboard.php" class="btn btn-secondary mb-3">Volver al Dashboard</a></p>

    <div class="card p-3 shadow mb-4">
        <h4>Agregar nueva cuenta</h4>
        <form method="POST" action="">
            <div class="mb-2">
                <label>Número de cuenta:</label>
                <input type="text" name="account_number" class="form-control" required>
            </div>
            <div class="mb-2">
                <label>Tipo de cuenta:</label>
                <input type="text" name="account_type" class="form-control" required>
            </div>
            <div class="mb-2">
                <label>Propietario:</label>
                <input type="text" name="owner_name" class="form-control" required>
            </div>
            <div class="mb-2">
                <label>Saldo inicial:</label>
                <input type="number" name="balance" step="0.01" class="form-control" required>
            </div>
            <button type="submit" name="add_account" class="btn btn-success mt-2">Agregar cuenta</button>
        </form>
    </div>

    <h4>Lista de cuentas</h4>
    <table class="table table-bordered table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Número</th>
                <th>Tipo</th>
                <th>Propietario</th>
                <th>Saldo</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $result->fetch_assoc()){ ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo $row['account_number']; ?></td>
                <td><?php echo $row['account_type']; ?></td>
                <td><?php echo $row['owner_name']; ?></td>
                <td><?php echo $row['balance']; ?></td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
