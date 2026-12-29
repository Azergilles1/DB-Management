<?php
/*
  ADS.PHP
  Role       : Gerer les pubs et voir leurs revenus
  Acces      : AD_MANAGER ou ADMIN
  Tables     : lit ad, ad_click, event_ad, event ; ecrit ad, event_ad
  A retenir  : revenu = poses x prix de pose + clics x prix par clic
*/
include 'db_connection.php'; ?>
<html>
<body>
<?php
$message = "";
include 'menu.php';
// PROTECTION : sans le bon role, die() arrete la page ici
if (!isset($_SESSION['role']) || ($_SESSION['role'] != 'AD_MANAGER' && $_SESSION['role'] != 'ADMIN')) {
    die("Access denied.");
}

// Formulaire 1 envoye : nouvelle pub
if (isset($_POST['title'])) {
    // mysqli_real_escape_string : evite que les apostrophes cassent la requete SQL
    $title = mysqli_real_escape_string($db, $_POST['title']);
    $price = (float) $_POST['price'];
    // Prix paye chaque fois que la pub est placee sur un event
    $placement = (float) $_POST['placement'];
    mysqli_query($db, "INSERT INTO ad (TITLE, PRICE_PER_CLICK, PLACEMENT_PRICE) VALUES ('$title', $price, $placement)");
}
// Formulaire 2 envoye : mettre une pub sur un event (relation N-N)
if (isset($_POST['ad_id'])) {
    $ad_id = (int) $_POST['ad_id'];
    // ID de l'event choisi ; (int) force un nombre
    $event_id = (int) $_POST['event_id'];
    $res = mysqli_query($db, "SELECT * FROM event_ad WHERE AD_ID = $ad_id AND EVENT_ID = $event_id");
    // Aucune ligne trouvee = le lien n'existe pas encore, on le cree
    if (!mysqli_fetch_array($res)) {
        mysqli_query($db, "INSERT INTO event_ad (EVENT_ID, AD_ID) VALUES ($event_id, $ad_id)");

    }
    $message = "Ad linked.";
}
?>
<!-- Titre et contenu affiches dans la page -->
<h1>Ads</h1>
<table border="1">
<tr><th>Ad</th><th>Placement price</th><th>Placements</th><th>Price per click</th><th>Clicks</th><th>Revenue</th></tr>
<?php
// DISTINCT : sinon les 2 JOIN compteraient plusieurs fois la meme ligne
$res = mysqli_query($db, "SELECT ad.TITLE, ad.PRICE_PER_CLICK, ad.PLACEMENT_PRICE,
                                 COUNT(DISTINCT ad_click.ID) AS CLICKS, COUNT(DISTINCT event_ad.EVENT_ID) AS PLACEMENTS
                          FROM ad LEFT JOIN ad_click ON ad.ID = ad_click.AD_ID
                                  LEFT JOIN event_ad ON ad.ID = event_ad.AD_ID GROUP BY ad.ID");
// Boucle : un tour par ligne renvoyee par la base
while ($row = mysqli_fetch_array($res)) {
    $title = $row['TITLE'];
    // Revenu de la pub = poses x prix de pose + clics x prix par clic
    $revenue = $row['PLACEMENTS'] * $row['PLACEMENT_PRICE'] + $row['CLICKS'] * $row['PRICE_PER_CLICK'];
    echo "<tr><td>$title</td><td>{$row['PLACEMENT_PRICE']}</td><td>{$row['PLACEMENTS']}</td><td>{$row['PRICE_PER_CLICK']}</td><td>{$row['CLICKS']}</td><td>$revenue</td></tr>";
}
?>
</table>
<h2>New ad</h2>
<!-- Formulaire : envoye a cette meme page, lu en PHP avec $_POST -->
<form method="post">
    Title: <input type="text" name="title" maxlength="150" required>
    Placement price: <input type="number" name="placement" min="0" max="999" step="0.01" required>
    Price per click: <input type="number" name="price" min="0" max="999" step="0.01" required>
    <input type="submit" value="Add">
</form>
<?php echo $message; ?>
<h2>Put an ad on an event</h2>
<!-- Formulaire : envoye a cette meme page, lu en PHP avec $_POST -->
<form method="post">
    <select name="ad_id">
    <?php
    $res = mysqli_query($db, "SELECT * FROM ad");
    // Boucle : un tour par ligne renvoyee par la base
    while ($row = mysqli_fetch_array($res)) {
        echo "<option value='{$row['ID']}'>" . $row['TITLE'] . "</option>";
    }
    ?>
    </select>
    <select name="event_id">
    <?php
    $res = mysqli_query($db, "SELECT * FROM event WHERE STATUS = 'OPEN'");
    // Boucle : un tour par ligne renvoyee par la base
    while ($row = mysqli_fetch_array($res)) {
        echo "<option value='{$row['ID']}'>" . $row['QUESTION'] . "</option>";
    }
    ?>
    </select>
    <input type="submit" value="Link">
</form>
</body>
</html>
