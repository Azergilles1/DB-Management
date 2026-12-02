<?php
/*
  INDEX.PHP
  Role       : Accueil : liste des events ouverts aux paris
  Acces      : tout le monde
  Tables     : lit user, event, market
  A retenir  : le marche favori du user est affiche en premier
*/
include 'db_connection.php'; ?>
<html>
<body>
<?php include 'menu.php'; ?>
<!-- Titre et contenu affiches dans la page -->
<h1>Open events</h1>
<table border="1">
<tr><th>Question</th><th>Market</th><th>End date</th><th>Yes: staked / odds</th><th>No: staked / odds</th><th></th></tr>
<?php
// ECRAN PERSONNALISE : les events du marche favori passent en premier
// 0 = aucun marche favori (visiteur ou user qui n'a pas encore parie)
$favourite = 0;
// Un user est-il connecte ?
if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $res = mysqli_query($db, "SELECT * FROM user WHERE ID = $user_id");
    $user = mysqli_fetch_array($res);
    $favourite = (int) $user['FAVOURITE_MARKET_ID'];
}

$sql = "SELECT event.*, market.NAME FROM event JOIN market ON event.MARKET_ID = market.ID
        WHERE STATUS = 'OPEN' AND END_DATE > NOW()
        ORDER BY (MARKET_ID = $favourite) DESC, END_DATE";
$res = mysqli_query($db, $sql);
// Boucle : un tour par ligne renvoyee par la base
while ($row = mysqli_fetch_array($res)) {
    $question = $row['QUESTION'];
    echo "<tr><td>$question</td><td>{$row['NAME']}</td><td>{$row['END_DATE']}</td>";
    echo "<td>{$row['YES_STAKE']} / {$row['YES_ODDS']}</td>";
    echo "<td>{$row['NO_STAKE']} / {$row['NO_ODDS']}</td>";
    echo "<td><a href='place_bet.php?event_id={$row['ID']}'>Bet</a></td></tr>";
}
?>
</table>
</body>
</html>
