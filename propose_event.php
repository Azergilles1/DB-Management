<?php
require 'db.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $market_id = 1; // ID du marché par défaut (Esport)
    $proposed_by = $_SESSION['user_id'] ?? 1; 
    $question = $_POST['question'];
    $start = $_POST['start_date'];
    $end = $_POST['end_date'];

    $sql = "INSERT INTO `EVENT` (MARKET_ID, PROPOSED_BY, QUESTION, STATUS, START_DATE, END_DATE, ODDS) 
            VALUES (?, ?, ?, 'PENDING', ?, ?, 2.00)";
    $stmt = $pdo->prepare($sql);
    
    if ($stmt->execute([$market_id, $proposed_by, $question, $start, $end])) {
        echo "<p'>Proposition send, waiting for validation</p>";
    } else {
        echo "<p'>Error</p>";
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Propose an event</title></head>
<body>
    <h2>Propose an event</h2>
    <form method="POST">
        <label>Question about event :</label><br>
        <input type="text" name="question" required><br><br>
        <label>Start date :</label><br>
        <input type="datetime-local" name="start_date" required><br><br>
        <label>End date :</label><br>
        <input type="datetime-local" name="end_date" required><br><br>
        <button type="submit">Propose</button>
    </form>
    <a href="index.php">Return</a>
</body>
</html>