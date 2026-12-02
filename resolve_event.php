<?php
/*
  RESOLVE_EVENT.PHP
  Role       : Donner le resultat d'un event et payer les gagnants
  Acces      : MODERATOR ou ADMIN
  Tables     : lit et ecrit event, bet ; ecrit user
  A retenir  : transaction : tout est paye, ou rien
*/
include 'db_connection.php'; ?>
<html>
<body>
<?php
include 'menu.php';
// PROTECTION : sans le bon role, die() arrete la page ici
if (!isset($_SESSION['role']) || ($_SESSION['role'] != 'MODERATOR' && $_SESSION['role'] != 'ADMIN')) {
    die("Access denied.");
}
$staff_id = $_SESSION['staff_id'];

// isset : vrai seulement si un bouton a ete clique
if (isset($_POST['event_id'])) {
    // ID de l'event choisi ; (int) force un nombre
    $event_id = (int) $_POST['event_id'];
    $result = $_POST['result'];

    mysqli_query($db, "START TRANSACTION");
    $res = mysqli_query($db, "SELECT * FROM event WHERE ID = $event_id AND STATUS = 'OPEN' AND END_DATE <= NOW() FOR UPDATE");
    $event = mysqli_fetch_array($res);

    // Refus si l'event n'est pas termine, deja resolu, ou si le resultat est invalide
    if (!$event || ($result != 'Yes' && $result != 'No')) {
        echo "This event cannot be resolved.";
    } else {
        // Total mise, puis part misee sur la bonne reponse
        $total = $event['YES_STAKE'] + $event['NO_STAKE'];
        if ($result == 'Yes') {
            $winning_stake = $event['YES_STAKE'];
        } else {
            $winning_stake = $event['NO_STAKE'];
        }

        // Pour chaque pari : calculer le statut et le gain, puis payer
        $res = mysqli_query($db, "SELECT * FROM bet WHERE EVENT_ID = $event_id");
        // Boucle : un tour par pari
        while ($bet = mysqli_fetch_array($res)) {
            if ($winning_stake == 0) {           // personne n'a gagne : tout le monde est rembourse
                $status = 'REFUNDED';
                $payout = $bet['AMOUNT'];
            } else if ($bet['CHOICE'] == $result) { // gagnant : mise x cote finale
                $status = 'WON';
                $payout = round($bet['AMOUNT'] * $total / $winning_stake, 2);
            } else {
                $status = 'LOST';
                $payout = 0;
            }
            mysqli_query($db, "UPDATE bet SET STATUS = '$status', PAYOUT = $payout WHERE ID = {$bet['ID']}");
            mysqli_query($db, "UPDATE user SET TOKEN_BALANCE = TOKEN_BALANCE + $payout WHERE ID = {$bet['USER_ID']}");
        }
        mysqli_query($db, "UPDATE event SET STATUS = 'RESOLVED', RESULT = '$result', RESOLVED_BY = $staff_id WHERE ID = $event_id");
        echo "Event resolved, winners are paid.";
    }
    // COMMIT : valide tout et libere les verrous
    mysqli_query($db, "COMMIT");
}
?>
<!-- Titre et contenu affiches dans la page -->
<h1>Events to resolve</h1>
<?php
$res = mysqli_query($db, "SELECT * FROM event WHERE STATUS = 'OPEN' AND END_DATE <= NOW()");
// Boucle : un tour par ligne renvoyee par la base
while ($row = mysqli_fetch_array($res)) {
    echo "<form method='post'>" . $row['QUESTION'] . " Result: ";
    // Champ cache : indique au serveur quel event est concerne
    echo "<input type='hidden' name='event_id' value='{$row['ID']}'>";
    echo "<input type='submit' name='result' value='Yes'> ";
    echo "<input type='submit' name='result' value='No'></form>";
}
?>
</body>
</html>
