<?php
/*
  MY_ACCOUNT.PHP
  Role       : Solde, paris et propositions du user
  Acces      : user connecte
  Tables     : lit user, bet, event
  A retenir  : lecture seule
*/
include 'db_connection.php'; ?>
<html>
<body>
<?php
include 'menu.php';
// PROTECTION : sans user connecte, die() arrete la page ici
if (!isset($_SESSION['user_id'])) {
    die("Log in as a user first.");
}
$user_id = $_SESSION['user_id'];
$res = mysqli_query($db, "SELECT * FROM user WHERE ID = $user_id");
$user = mysqli_fetch_array($res);
echo "<h1>" . $user['USERNAME'] . "</h1>";
echo "Balance: {$user['TOKEN_BALANCE']} tokens";
?>
<h2>My bets</h2>
<table border="1">
<tr><th>Event</th><th>Choice</th><th>Amount</th><th>Status</th><th>Received</th></tr>
<?php
$res = mysqli_query($db, "SELECT bet.*, event.QUESTION FROM bet JOIN event ON bet.EVENT_ID = event.ID WHERE USER_ID = $user_id");
// Boucle : un tour par ligne renvoyee par la base
while ($row = mysqli_fetch_array($res)) {
    $question = $row['QUESTION'];
    echo "<tr><td>$question</td><td>{$row['CHOICE']}</td><td>{$row['AMOUNT']}</td><td>{$row['STATUS']}</td><td>{$row['PAYOUT']}</td></tr>";
}
?>
</table>
<h2>My events</h2>
<table border="1">
<tr><th>Event</th><th>Status</th></tr>
<?php
$res = mysqli_query($db, "SELECT * FROM event WHERE PROPOSED_BY = $user_id");
// Boucle : un tour par ligne renvoyee par la base
while ($row = mysqli_fetch_array($res)) {
    $question = $row['QUESTION'];
    echo "<tr><td>$question</td><td>{$row['STATUS']}</td></tr>";
}
?>
</table>
</body>
</html>
