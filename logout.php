<?php
/*
  LOGOUT.PHP
  Role       : Deconnexion
  Acces      : user ou staff connecte
  Tables     : aucune
  A retenir  : vide la session
*/
include 'db_connection.php';
// Oublie le profil connecte
session_destroy();
echo "You are logged out. <a href='index.php'>Home</a>";
?>
