<?php
session_start();
if(!isset($_SESSION['username'])){
    header("Location: index.php");
    exit;
}
include "config.php";

if(isset($_POST['add_transaction'])){
    $account_id = $_POST['account_id'];
    $type = $_POST['type'];
    $amount = $_POST['amount'];

    $stmt = $conn->prepare("SELECT balance FROM accounts WHERE id=?");
    $stmt->bind_param("i", $account_id);
    $stmt->execute();
    $stmt->bind_result($balance);
    $stmt->fetch();
    $stmt->close();

    if($type == 'retiro' && $balance < $amount){
        $error = "Saldo insuficiente";
    } else {
        $balance = ($type == 'deposito') ? $balance + $amount : $balance - $amount;

        $stmt = $conn->prepare("UPDATE accounts SET balance=? WHERE id=?");
        $stmt->bind_param("di", $balance, $account_id);
        $stmt->execute();
        $stmt->close();

        $stmt = $conn->prepare("INSERT INTO transactions (account_id, type, amount) VALUES (?, ?, ?)");
        $stmt->bind_param("isd", $account_id, $type, $amount);
        $stmt->execute();
        $stmt->close();
    }
}

$result = $conn->query("SELECT t.id, t.account_id, a.account_number, t.type, t.amount, t.date 
                        FROM transactions t 
                        JOIN accounts a ON t.account_id = a.id");

$accounts = $conn->query("SELECT * FROM accounts");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Transacciones - Proyecto Banco</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
    <h2>Gestión de Transacciones</h2>
    <p><a href="dashboard.php" class="btn btn-secondary mb-3">Volver al Dashboard</a></p>

    <?php if(isset($error)) { echo "<div class='alert alert-danger'>$error</div>"; } ?>

    <div class="card p-3 shadow mb-4">
        <h4>Agregar transacción</h4>
        <form method="POST" action="">
            <div class="mb-2">
                <label>Cuenta:</label>
                <select name="account_id" class="form-select" required>
                    <?php while($acc = $accounts->fetch_assoc()){ ?>
                    <option value="<?php echo $acc['id']; ?>"><?php echo $acc['account_number'] . " - " . $acc['owner_name']; ?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="mb-2">
                <label>Tipo:</label>
                <select name="type" class="form-select" required>
                    <option value="deposito">Depósito</option>
                    <option value="retiro">Retiro</option>
                </select>
            </div>
            <div class="mb-2">
                <label>Monto:</label>
                <input type="number" name="amount" step="0.01" class="form-control" required>
            </div>
            <button type="submit" name="add_transaction" class="btn btn-success mt-2">Agregar</button>
        </form>
    </div>

    <h4>Historial de transacciones</h4>
    <table class="table table-bordered table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Cuenta</th>
                <th>Tipo</th>
                <th>Monto</th>
                <th>Fecha</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $result->fetch_assoc()){ ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo $row['account_number']; ?></td>
                <td><?php echo $row['type']; ?></td>
                <td><?php echo $row['amount']; ?></td>
                <td><?php echo $row['date']; ?></td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
