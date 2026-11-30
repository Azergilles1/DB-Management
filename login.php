<?php
require 'db.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    
    $stmt = $pdo->prepare("SELECT ID FROM `USER` WHERE EMAIL = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user) {
        $_SESSION['user_id'] = $user['ID'];
        echo "<p>Connexion successed ! <a href='index.php'>Go to home</a></p>";
    } else {
        echo "<p>Cannot found user id</p>";
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Connexion</title></head>
<body>
    <h2>Connexion</h2>
    <form method="POST">
        <label>Email :</label><br>
        <input type="email" name="email" required><br><br>
        <button type="submit">Connect</button>
    </form>
</body>
</html>