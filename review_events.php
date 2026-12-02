<?php
/*
  REVIEW_EVENTS.PHP
  Role       : Approuver ou rejeter les events proposes
  Acces      : MODERATOR ou ADMIN
  Tables     : lit et ecrit event
  A retenir  : PENDING devient OPEN ou REJECTED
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
    // Le bouton clique decide du nouveau statut
    if ($_POST['decision'] == 'Approve') {
        $status = 'OPEN';
    } else {
        $status = 'REJECTED';
    }
    mysqli_query($db, "UPDATE event SET STATUS = '$status', REVIEWED_BY = $staff_id WHERE ID = $event_id AND STATUS = 'PENDING'");
    echo "Saved.";
}
?>
<!-- Titre et contenu affiches dans la page -->
<h1>Events to review</h1>
<?php
$res = mysqli_query($db, "SELECT * FROM event WHERE STATUS = 'PENDING'");
// Boucle : un tour par ligne renvoyee par la base
while ($row = mysqli_fetch_array($res)) {
    echo "<form method='post'>" . $row['QUESTION'] . " (ends {$row['END_DATE']}) ";
    // Champ cache : indique au serveur quel event est concerne
    echo "<input type='hidden' name='event_id' value='{$row['ID']}'>";
    echo "<input type='submit' name='decision' value='Approve'> ";
    echo "<input type='submit' name='decision' value='Reject'></form>";
}
?>
</body>
</html>
