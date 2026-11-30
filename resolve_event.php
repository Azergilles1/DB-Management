<?php
require 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $event_id = $_POST['event_id'];
    $result = $_POST['result']; // ex: 'Oui' ou 'Non'

    // 1. Mettre à jour l'événement (BPMN: Close bets / Resolve)
    $stmt = $pdo->prepare("UPDATE `EVENT` SET STATUS = 'RESOLVED', RESULT = ? WHERE ID = ?");
    $stmt->execute([$result, $event_id]);

    // 2. Récupérer la cote de l'événement
    $stmt = $pdo->prepare("SELECT ODDS FROM `EVENT` WHERE ID = ?");
    $stmt->execute([$event_id]);
    $event = $stmt->fetch();
    $odds = $event['ODDS'];

    // 3. Trouver tous les paris pour cet événement
    // (Dans un vrai système, on vérifierait sur quoi l'utilisateur a parié. 
    // Ici, on considère que tous les paris sur cet événement sont gagnants pour l'exemple)
    $bets_stmt = $pdo->prepare("SELECT * FROM `BET` WHERE EVENT_ID = ?");
    $bets_stmt->execute([$event_id]);
    $bets = $bets_stmt->fetchAll();

    foreach ($bets as $bet) {
        $user_id = $bet['USER_ID'];
        $amount = $bet['AMOUNT'];
        
        // Calcul du gain (BPMN: Win token balance += bet_size * odds)
        $winnings = $amount * $odds;

        // Créditer l'utilisateur
        $update_user = $pdo->prepare("UPDATE `USER` SET TOKEN_BALANCE = TOKEN_BALANCE + ? WHERE ID = ?");
        $update_user->execute([$winnings, $user_id]);

        // Tracer dans WIN_TOKEN
        $insert_token = $pdo->prepare("INSERT INTO `WIN_TOKEN` (USER_ID, AMOUNT, CREATED_AT) VALUES (?, ?, NOW())");
        $insert_token->execute([$user_id, $winnings]);
    }

    echo "<p'>Événement $event_id resolved with success (Result: $result).</p>";
}
?>
<!DOCTYPE html>
<html>
<head><title>Resolve an eventt</title></head>
<body>
    <h2>Resolve an event (Admin)</h2>
    <form method="POST">
        <label>ID event</label><br>
        <input type="number" name="event_id" required><br><br>
        <label>Résult :</label><br>
        <input type="text" name="result" required><br><br>
        <button type="submit">Resolve and pay</button>
    </form>
    <a href="index.php">Return</a>
</body>
</html>