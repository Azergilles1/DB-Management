<?php
/*
  STAFF_LOGIN.PHP
  Role       : Connexion d'un membre du staff (par email)
  Acces      : tout le monde
  Tables     : lit staff
  A retenir  : garde le role dans $_SESSION['role']
*/
include 'db_connection.php';
// Texte affiche plus bas dans la page
$message = "";
// isset : vrai seulement si le formulaire a ete envoye
if (isset($_POST['email'])) {
    $email = mysqli_real_escape_string($db, $_POST['email']);
    $res = mysqli_query($db, "SELECT * FROM staff WHERE EMAIL = '$email'");
    $row = mysqli_fetch_array($res);
    // $row est vide si aucun compte n'a cet email
    if ($row) {
        session_unset(); // deconnecte le profil precedent
        // On retient qui est connecte, et son role juste apres
        $_SESSION['staff_id'] = $row['ID'];
        $_SESSION['role'] = $row['ROLE'];
        $page = "index.php";
        if ($row['ROLE'] == 'MODERATOR') {
            $page = "review_events.php";
        } else if ($row['ROLE'] == 'AD_MANAGER') {
            $page = "ads.php";
        } else if ($row['ROLE'] == 'ANALYST') {
            $page = "dashboard.php";
        } else if ($row['ROLE'] == 'ADMIN') {
            $page = "admin.php";
        }       
        // Redirection : doit se faire avant tout affichage HTML
        header("Location: $page");
        exit;
    } else {
        $message = "Unknown email.";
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
    <input type="submit" value="Log in">
</form>
</body>
</html>
