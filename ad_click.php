<?php
/*
  AD_CLICK.PHP
  Role       : Enregistre un clic sur une pub
  Acces      : user connecte
  Tables     : lit event_ad, ecrit ad_click
  A retenir  : chaque clic = revenu + donnee pour le ML
*/
include 'db_connection.php';
$ad_id = (int) $_GET['ad_id'];
// ID de l'event dans l'adresse (?event_id=...) ; (int) force un nombre
$event_id = (int) $_GET['event_id'];
$res = mysqli_query($db, "SELECT * FROM event_ad WHERE AD_ID = $ad_id AND EVENT_ID = $event_id");
// On n'enregistre que si un user est connecte et si la pub est bien liee a l'event
if (isset($_SESSION['user_id']) && mysqli_fetch_array($res)) {
    $user_id = $_SESSION['user_id'];
    mysqli_query($db, "INSERT INTO ad_click (AD_ID, EVENT_ID, USER_ID, CREATED_AT) VALUES ($ad_id, $event_id, $user_id, NOW())");
}
echo "Thank you for your click! <a href='place_bet.php?event_id=$event_id'>Back</a>";
?>
