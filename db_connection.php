<?php
/*
  DB_CONNECTION.PHP
  Role       : Connexion a la base de donnees
  Acces      : inclus en haut de toutes les pages
  Tables     : aucune (ouvre seulement la connexion)
  A retenir  : $db est utilise ensuite dans chaque mysqli_query($db, ...)
*/
// serveur, utilisateur, mot de passe (vide dans XAMPP), nom de la base
$db = mysqli_connect("localhost", "root", "", "prediction_simple");
session_start(); // permet d'utiliser $_SESSION (qui est connecte)
?>
