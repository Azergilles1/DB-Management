<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$database = 'db_project'; // Nom de votre base de données dans phpMyAdmin

// Connexion à la base de données MySQL
$dblink = @mysqli_connect($host, $user, $pass, $database);

// Vérification de la connexion avec mysqli_connect_error()
if (!$dblink) {
    die('Could not connect: ' . mysqli_connect_error());
}
?>