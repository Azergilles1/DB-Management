<?php
require 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $email = $_POST['email'];
    
    try {
        $pdo->beginTransaction();

        // 1. Créer l'utilisateur avec 100 jetons par défaut
        $sql = "INSERT INTO `USER` (USERNAME, EMAIL, TOKEN_BALANCE) VALUES (?, ?, 100.00)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$username, $email]);
        
        $user_id = $pdo->lastInsertId();

        // 2. Tracer l'allocation initiale dans WIN_TOKEN (BPMN)
        $sql2 = "INSERT INTO `WIN_TOKEN` (USER_ID, AMOUNT, CREATED_AT) VALUES (?, 100.00, NOW())";
        $stmt2 = $pdo->prepare($sql2);
        $stmt2->execute([$user_id]);

        $pdo->commit();
        echo "<p'>Account created ! 100 Tokens received !</p>";
    } catch (Exception $e) {
        $pdo->rollBack();
        echo "<p'>Error : " . $e->getMessage() . "</p>";
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Inscription</title></head>
<body>
    <h2>Creating an account</h2>
    <form method="POST">
        <label>Username :</label><br>
        <input type="text" name="username" required><br><br>
        <label>Email :</label><br>
        <input type="email" name="email" required><br><br>
        <button type="submit">Inscription</button>
    </form>
    <a href="index.php">Back to home</a>
</body>
</html>