<?php
/*
  PLACE_BET.PHP
  Role       : Parier sur un event (+ pubs de l'event)
  Acces      : user connecte
  Tables     : lit et ecrit event, user, bet ; lit ad, event_ad
  A retenir  : PAGE LA PLUS IMPORTANTE : transaction en 5 etapes
*/
include 'db_connection.php'; ?>
<html>
<body>
<?php
// PROTECTION : sans user connecte, die() arrete la page ici
if (!isset($_SESSION['user_id'])) {
    include 'menu.php';
    die("Log in as a user first.");
}
$user_id = $_SESSION['user_id'];
// ID de l'event dans l'adresse (?event_id=...) ; (int) force un nombre
$event_id = (int) $_GET['event_id'];

// Texte affiche plus bas, sous le menu
$message = "";

// isset : vrai seulement si le formulaire a ete envoye
if (isset($_POST['amount'])) {
    // Montant arrondi a 2 decimales
    $amount = round((float) $_POST['amount'], 2);
    $choice = $_POST['choice'];

    // DEBUT DE LA TRANSACTION. FOR UPDATE = verrou exclusif (Session 1) jusqu'au COMMIT :
    // deux paris en meme temps ne peuvent donc pas utiliser le meme solde (lost update)
    mysqli_query($db, "START TRANSACTION");
    $res = mysqli_query($db, "SELECT * FROM event WHERE ID = $event_id AND STATUS = 'OPEN' AND END_DATE > NOW() FOR UPDATE");
    $event = mysqli_fetch_array($res);
    $res = mysqli_query($db, "SELECT * FROM user WHERE ID = $user_id FOR UPDATE");
    $user = mysqli_fetch_array($res);

    // L'event n'existe pas, n'est pas publie ou est deja termine
    if (!$event) {
        $message = "This event is not open.";
    } else if ($choice != 'Yes' && $choice != 'No') {
        $message = "Choose Yes or No.";
    } else if ($amount <= 0 || $amount > $user['TOKEN_BALANCE']) {
        $message = "Wrong amount or not enough tokens.";
    } else {
        // ETAPE 1 : enregistrer le pari
        mysqli_query($db, "INSERT INTO bet (USER_ID, EVENT_ID, CHOICE, AMOUNT, STATUS, CREATED_AT)
                           VALUES ($user_id, $event_id, '$choice', $amount, 'OPEN', NOW())");

        // ETAPE 2 : retirer les tokens du solde du user
        mysqli_query($db, "UPDATE user SET TOKEN_BALANCE = TOKEN_BALANCE - $amount WHERE ID = $user_id");

        // ETAPE 3 : ajouter la mise au total Yes ou No de l'event
        if ($choice == 'Yes') {
            mysqli_query($db, "UPDATE event SET YES_STAKE = YES_STAKE + $amount WHERE ID = $event_id");
        } else {
            mysqli_query($db, "UPDATE event SET NO_STAKE = NO_STAKE + $amount WHERE ID = $event_id");
        }

        // ETAPE 4 : recalculer les cotes = total mise / mise sur ce choix
        // Exemple : 20 sur Yes et 5 sur No -> cote Yes = 25/20 = 1.25 et cote No = 25/5 = 5
        mysqli_query($db, "UPDATE event SET YES_ODDS = (YES_STAKE + NO_STAKE) / YES_STAKE WHERE ID = $event_id AND YES_STAKE > 0");
        mysqli_query($db, "UPDATE event SET NO_ODDS = (YES_STAKE + NO_STAKE) / NO_STAKE WHERE ID = $event_id AND NO_STAKE > 0");

        // ETAPE 5 : marche favori = celui ou le user a fait le plus de paris (GROUP BY)
        $res = mysqli_query($db, "SELECT COUNT(*) AS NB, MARKET_ID FROM bet JOIN event ON bet.EVENT_ID = event.ID
                                  WHERE USER_ID = $user_id GROUP BY MARKET_ID ORDER BY NB DESC");
        $row = mysqli_fetch_array($res);
        mysqli_query($db, "UPDATE user SET FAVOURITE_MARKET_ID = {$row['MARKET_ID']} WHERE ID = $user_id");
        $message = "Bet placed!";
    }
    // COMMIT : valide tout et libere les verrous
    mysqli_query($db, "COMMIT");
}

// Le menu est affiche APRES le pari pour montrer le nouveau solde
include 'menu.php';
echo $message;

$res = mysqli_query($db, "SELECT * FROM event WHERE ID = $event_id AND STATUS = 'OPEN'");
$event = mysqli_fetch_array($res);
// L'event n'existe pas, n'est pas publie ou est deja termine
if (!$event) {
    die("This event is not open.");
}
echo "<h1>" . $event['QUESTION'] . "</h1>";
echo "Yes: {$event['YES_STAKE']} staked, odds {$event['YES_ODDS']}<br>";
echo "No: {$event['NO_STAKE']} staked, odds {$event['NO_ODDS']}<br><br>";
?>
<!-- Formulaire : envoye a cette meme page, lu en PHP avec $_POST -->
<form method="post">
    <input type="radio" name="choice" value="Yes" required> Yes
    <input type="radio" name="choice" value="No"> No<br>
    Amount: <input type="number" name="amount" min="0.01" step="0.01" required>
    <input type="submit" value="Bet">
</form>
<?php
// Pubs liees a cet event (JOIN entre ad et event_ad)
$res = mysqli_query($db, "SELECT * FROM ad JOIN event_ad ON ad.ID = event_ad.AD_ID WHERE EVENT_ID = $event_id");
// Boucle : un tour par pub liee a cet event
while ($ad = mysqli_fetch_array($res)) {
    $title = $ad['TITLE'];
    echo "<p>Ad: <a href='ad_click.php?ad_id={$ad['AD_ID']}&event_id=$event_id'>$title</a></p>";
}
?>
</body>
</html>
