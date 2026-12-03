<?php
/*
  STAFF_LOGIN.PHP
  Role       : Connexion d'un membre du staff (mot de passe requis pour ADMIN)
  Acces      : tout le monde
  Tables     : lit staff
  A retenir  : garde le role dans $_SESSION['role']
*/
include 'db_connection.php';
// Texte affiche plus bas dans la page
$message = "";
// isset : vrai seulement si le formulaire a ete envoye
if (isset($_POST['email'])) {
    $email = trim($_POST['email']);
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    $stmt = mysqli_prepare($db, "SELECT ID, ROLE, PASSWORD_HASH FROM staff WHERE EMAIL = ?");
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $staff_id, $role, $password_hash);
    $found = mysqli_stmt_fetch($stmt);
    mysqli_stmt_close($stmt);

    // $row est vide si aucun compte n'a cet email
    if ($found && ($role != 'ADMIN' || ($password_hash !== null && password_verify($password, $password_hash)))) {
        session_unset(); // deconnecte le profil precedent
        // On retient qui est connecte, et son role juste apres
        $_SESSION['staff_id'] = $staff_id;
        $_SESSION['role'] = $role;
        $page = "index.php";
        if ($role == 'MODERATOR') {
            $page = "review_events.php";
        } else if ($role == 'AD_MANAGER') {
            $page = "ads.php";
        } else if ($role == 'ANALYST') {
            $page = "dashboard.php";
        } else if ($role == 'ADMIN') {
            $page = "admin.php";
        }       
        // Redirection : doit se faire avant tout affichage HTML
        header("Location: $page");
        exit;
    } else {
        $message = "Invalid email or password.";
    }
}
?>

<html>
<body>
<?php include 'menu.php'; ?>
<!-- Titre et contenu affiches dans la page -->
<h1>Staff log in</h1>
<?php echo $message; ?>
<!-- Formulaire : envoye a cette meme page, lu en PHP avec $_POST -->
<form method="post">
    Email: <input type="email" name="email" required>
    Password (required for ADMIN): <input type="password" name="password" autocomplete="current-password">
    <input type="submit" value="Log in">
</form>
</body>
</html>
