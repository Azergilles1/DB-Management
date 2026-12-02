<?php
/*
  PROPOSE_EVENT.PHP
  Role       : Formulaire pour proposer un event
  Acces      : user connecte
  Tables     : lit market, ecrit event
  A retenir  : l'event est PENDING : un moderateur doit le valider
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
?>
<!-- Titre et contenu affiches dans la page -->
<h1>Propose an event</h1>
<?php
// isset : vrai seulement si le formulaire a ete envoye
if (isset($_POST['question'])) {
    $market_id = (int) $_POST['market_id'];
    // mysqli_real_escape_string : evite que les apostrophes cassent la requete SQL
    $question = mysqli_real_escape_string($db, $_POST['question']);
    $end_date = mysqli_real_escape_string($db, $_POST['end_date']);
    $end_date_timestamp = strtotime($_POST['end_date']);

    if ($end_date_timestamp === false || $end_date_timestamp <= time()) {
        echo "The event must not be finished";
    }
    else{

        mysqli_query($db, "INSERT INTO event (MARKET_ID, PROPOSED_BY, QUESTION, STATUS, END_DATE)
                        VALUES ($market_id, $user_id, '$question', 'PENDING', '$end_date')");
        echo "Event sent, a moderator will review it.";
        }
    }
?>
<!-- Formulaire : envoye a cette meme page, lu en PHP avec $_POST -->
<form method="post">
    Question (yes / no): <input type="text" name="question" maxlength="300" required><br>
    Market: <select name="market_id">
    <?php
    $res = mysqli_query($db, "SELECT * FROM market");
    // Boucle : un tour par ligne renvoyee par la base
    while ($row = mysqli_fetch_array($res)) {
        echo "<option value='{$row['ID']}'>{$row['NAME']}</option>";
    }
    ?>
    </select><br>
    End date: <input type="datetime-local" name="end_date" min="<?= date('Y-m-d\TH:i') ?>" required><br>
    <input type="submit" value="Propose">
</form>
</body>
</html>
