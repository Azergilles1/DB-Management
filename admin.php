<?php
/*
  ADMIN.PHP
  Role       : Voir et ajouter des membres du staff
  Acces      : ADMIN uniquement
  Tables     : lit et ecrit staff
  A retenir  : c'est ici qu'on donne les roles
*/
include 'db_connection.php'; ?>
<html>
<body>
<?php
include 'menu.php';
// PROTECTION : sans le bon role, die() arrete la page ici
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'ADMIN') {
    die("Access denied.");
}

// isset : vrai seulement si le formulaire a ete envoye
if (isset($_POST['email'])) {
    // mysqli_real_escape_string : evite que les apostrophes cassent la requete SQL
    $name = mysqli_real_escape_string($db, $_POST['name']);
    $email = mysqli_real_escape_string($db, $_POST['email']);
    $role = mysqli_real_escape_string($db, $_POST['role']);
    $res = mysqli_query($db, "SELECT * FROM staff WHERE EMAIL = '$email'");
    // Une ligne trouvee = l'email existe deja
    if (mysqli_fetch_array($res)) {
        echo "This email is already used.";
    } else {
        mysqli_query($db, "INSERT INTO staff (NAME, EMAIL, ROLE) VALUES ('$name', '$email', '$role')");
        echo "Staff member added.";
    }
}
?>
<!-- Titre et contenu affiches dans la page -->
<h1>Staff</h1>
<table border="1">
<tr><th>Name</th><th>Email</th><th>Role</th></tr>
<?php
$res = mysqli_query($db, "SELECT * FROM staff");
// Boucle : un tour par ligne renvoyee par la base
while ($row = mysqli_fetch_array($res)) {
    echo "<tr><td>" . $row['NAME'] . "</td><td>" . $row['EMAIL'] . "</td><td>{$row['ROLE']}</td></tr>";
}
?>
</table>
<h2>Add a staff member</h2>
<!-- Formulaire : envoye a cette meme page, lu en PHP avec $_POST -->
<form method="post">
    Name: <input type="text" name="name" maxlength="100" required>
    Email: <input type="email" name="email" maxlength="255" required>
    Role: <select name="role">
        <option>MODERATOR</option><option>AD_MANAGER</option><option>ANALYST</option><option>ADMIN</option>
    </select>
    <input type="submit" value="Add">
</form>
</body>
</html>
