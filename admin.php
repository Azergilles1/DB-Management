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

$message = "";
// isset : vrai seulement si le formulaire a ete envoye
if (isset($_POST['email'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $role = $_POST['role'];
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    $valid_roles = array('MODERATOR', 'AD_MANAGER', 'ANALYST', 'ADMIN');

    if (!in_array($role, $valid_roles, true)) {
        $message = "Invalid role.";
    } else if ($role == 'ADMIN' && $password === '') {
        $message = "A password is required for admin accounts.";
    } else {
        $stmt = mysqli_prepare($db, "SELECT ID FROM staff WHERE EMAIL = ?");
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);
        $email_exists = mysqli_stmt_num_rows($stmt) > 0;
        mysqli_stmt_close($stmt);

        if ($email_exists) {
            $message = "This email is already used.";
        } else {
            $password_hash = $role == 'ADMIN'
                ? password_hash($password, PASSWORD_DEFAULT)
                : null;
            $stmt = mysqli_prepare($db, "INSERT INTO staff (NAME, EMAIL, ROLE, PASSWORD_HASH) VALUES (?, ?, ?, ?)");
            mysqli_stmt_bind_param($stmt, "ssss", $name, $email, $role, $password_hash);
            if (mysqli_stmt_execute($stmt)) {
                $message = "Staff member added.";
            } else {
                $message = "Unable to add staff member.";
            }
            mysqli_stmt_close($stmt);
        }
    }
}
?>
<!-- Titre et contenu affiches dans la page -->
<?php echo $message; ?>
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
    Password (required for ADMIN): <input type="password" name="password" autocomplete="new-password">
    Role: <select name="role">
        <option>MODERATOR</option><option>AD_MANAGER</option><option>ANALYST</option><option>ADMIN</option>
    </select>
    <input type="submit" value="Add">
</form>
</body>
</html>
