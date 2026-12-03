<?php
/*
  LOGIN.PHP
  Role       : Connexion d'un user (par email)
  Acces      : tout le monde
  Tables     : lit user, ecrit login_log
  A retenir  : login_log sert a l'analyse du churn
*/
include 'db_connection.php';
// Texte affiche plus bas dans la page
$message = "";
// isset : vrai seulement si le formulaire a ete envoye
if (isset($_POST['email'])) {
    $email = mysqli_real_escape_string($db, $_POST['email']);
    $res = mysqli_query($db, "SELECT * FROM user WHERE EMAIL = '$email'");
    $row = mysqli_fetch_array($res);
    // $row est vide si aucun compte n'a cet email
    if ($row) {
        session_unset(); // deconnecte le profil precedent
        // On retient qui est connecte, d'une page a l'autre
        $_SESSION['user_id'] = $row['ID'];
        mysqli_query($db, "INSERT INTO login_log (USER_ID, CREATED_AT) VALUES ({$row['ID']}, NOW())");
        $message = "You are logged in.";
        header("Location: my_account.php");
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
<h1>User log in</h1>
<?php echo $message; ?>
<!-- Formulaire : envoye a cette meme page, lu en PHP avec $_POST -->
<form method="post">
    Email: <input type="email" name="email" required>
    <input type="submit" value="Log in">
</form>
</body>
</html>
