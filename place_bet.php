<?php
require 'db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    die("Connect first <a href='login.php'>Login</a>");
}
$user_id = $_SESSION['user_id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $event_id = $_POST['event_id'];
    $amount = floatval($_POST['amount']);

    // 1. Vérifier le solde (BPMN: Enough tokens ?)
    $stmt = $pdo->prepare("SELECT TOKEN_BALANCE FROM `USER` WHERE ID = ?");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch();

    if ($user['TOKEN_BALANCE'] >= $amount && $amount > 0) {
        try {
            $pdo->beginTransaction();

            // 2. Déduire le solde
            $update = $pdo->prepare("UPDATE `USER` SET TOKEN_BALANCE = TOKEN_BALANCE - ? WHERE ID = ?");
            $update->execute([$amount, $user_id]);

            // 3. Enregistrer le pari
            $insert = $pdo->prepare("INSERT INTO `BET` (USER_ID, EVENT_ID, AMOUNT, CREATED_AT) VALUES (?, ?, ?, NOW())");
            $insert->execute([$user_id, $event_id, $amount]);

            $pdo->commit();
            echo "<p>Bet $amount placed on evenement $event_id !</p>";
        } catch (Exception $e) {
            $pdo->rollBack();
            echo "<p>Error : " . $e->getMessage() . "</p>";
        }
    } else {
        // BPMN: Deny bet request
        echo "<p>Not enough sold (Sold: {$user['TOKEN_BALANCE']}).</p>";
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Place a bet</title></head>
<body>
    <h2>Place a bet</h2>
    <form method="POST">
        <label>Event ID :</label><br>
        <input type="number" name="event_id" required><br><br>
        <label>Amount (Tokens) :</label><br>
        <input type="number" step="0.01" name="amount" required><br><br>
        <button type="submit">Bet</button>
    </form>
    <a href="index.php">Return</a>
</body>
</html>