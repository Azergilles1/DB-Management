<?php
/*
  DASHBOARD.PHP
  Role       : KPIs et donnees pour le machine learning
  Acces      : ANALYST ou ADMIN
  Tables     : lit user, login_log, bet, ad_click, ad, event, market
  A retenir  : une requete par chiffre ou par tableau
*/
include 'db_connection.php'; ?>
<html>
<body>
<?php
include 'menu.php';
// PROTECTION : sans le bon role, die() arrete la page ici
if (!isset($_SESSION['role']) || ($_SESSION['role'] != 'ANALYST' && $_SESSION['role'] != 'ADMIN')) {
    die("Access denied.");
}
?>
<!-- Titre et contenu affiches dans la page -->
<h1>KPIs</h1>
<?php
$res = mysqli_query($db, "SELECT COUNT(*) AS NB FROM user");
$row = mysqli_fetch_array($res);
echo "Number of users: {$row['NB']}<br>";

$res = mysqli_query($db, "SELECT COUNT(DISTINCT USER_ID) AS NB FROM login_log WHERE CREATED_AT > NOW() - INTERVAL 30 DAY");
$row = mysqli_fetch_array($res);
echo "Active users (30 days): {$row['NB']}<br>";

$res = mysqli_query($db, "SELECT COUNT(*) AS NB, SUM(AMOUNT) AS TOTAL, AVG(AMOUNT) AS AVERAGE FROM bet");
$row = mysqli_fetch_array($res);
echo "Bets: {$row['NB']}, tokens staked: {$row['TOTAL']}, average bet: " . round((float) $row['AVERAGE'], 2) . "<br>";

$res = mysqli_query($db, "SELECT SUM(PRICE_PER_CLICK) AS TOTAL FROM ad_click JOIN ad ON ad_click.AD_ID = ad.ID");
$row = mysqli_fetch_array($res);
echo "Ad revenue: {$row['TOTAL']} euros<br>";
?>
<h2>Bets by market (which events to promote?)</h2>
<table border="1">
<tr><th>Market</th><th>Bets</th><th>Tokens</th></tr>
<?php
$res = mysqli_query($db, "SELECT market.NAME, COUNT(*) AS NB, SUM(AMOUNT) AS TOTAL FROM bet, event, market
                          WHERE bet.EVENT_ID = event.ID AND event.MARKET_ID = market.ID GROUP BY market.NAME");
// Boucle : un tour par ligne renvoyee par la base
while ($row = mysqli_fetch_array($res)) {
    echo "<tr><td>{$row['NAME']}</td><td>{$row['NB']}</td><td>{$row['TOTAL']}</td></tr>";
}
?>
</table>
<h2>Logins by user (churn analysis)</h2>
<table border="1">
<tr><th>User</th><th>Logins</th><th>Last login</th></tr>
<?php
$res = mysqli_query($db, "SELECT user.USERNAME, COUNT(login_log.ID) AS NB, MAX(login_log.CREATED_AT) AS LAST_LOGIN
                          FROM user LEFT JOIN login_log ON user.ID = login_log.USER_ID GROUP BY user.ID");
// Boucle : un tour par ligne renvoyee par la base
while ($row = mysqli_fetch_array($res)) {
    $username = $row['USERNAME'];
    echo "<tr><td>$username</td><td>{$row['NB']}</td><td>{$row['LAST_LOGIN']}</td></tr>";
}
?>
</table>
<h2>Clicks by event and ad (which ads on which events?)</h2>
<table border="1">
<tr><th>Event</th><th>Ad</th><th>Clicks</th></tr>
<?php
$res = mysqli_query($db, "SELECT event.QUESTION, ad.TITLE, COUNT(*) AS NB FROM ad_click, event, ad
                          WHERE ad_click.EVENT_ID = event.ID AND ad_click.AD_ID = ad.ID GROUP BY event.ID, ad.ID");
// Boucle : un tour par ligne renvoyee par la base
while ($row = mysqli_fetch_array($res)) {
    echo "<tr><td>" . $row['QUESTION'] . "</td><td>" . $row['TITLE'] . "</td><td>{$row['NB']}</td></tr>";
}
?>
</table>
</body>
</html>
