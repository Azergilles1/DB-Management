<?php
/*
  REGISTER.PHP
  Role       : Creation d'un compte user
  Acces      : tout le monde
  Tables     : lit et ecrit user
  A retenir  : 100 tokens offerts a l'inscription
*/
include 'db_connection.php'; ?>
<html>
<body>
<?php include 'menu.php'; ?>
<!-- Titre et contenu affiches dans la page -->
<h1>Create an account</h1>
<?php
// isset : vrai seulement si le formulaire a ete envoye
if (isset($_POST['email'])) {
    // mysqli_real_escape_string : evite que les apostrophes cassent la requete SQL
    $username = mysqli_real_escape_string($db, $_POST['username']);
    $email = mysqli_real_escape_string($db, $_POST['email']);

    $res = mysqli_query($db, "SELECT * FROM user WHERE EMAIL = '$email'");
    // Une ligne trouvee = l'email existe deja
    if (mysqli_fetch_array($res)) {
        echo "This email is already used.";
    } else {
        // 100 = tokens offerts a chaque nouveau user
        mysqli_query($db, "INSERT INTO user (USERNAME, EMAIL, TOKEN_BALANCE, CREATED_AT)
                           VALUES ('$username', '$email', 100, NOW())");
        echo "Account created, you received 100 tokens. You can now log in.";
    }
}
?>
<!-- Formulaire : envoye a cette meme page, lu en PHP avec $_POST -->
<form method="post">
    Username: <input type="text" name="username" maxlength="100" required><br>
    Email: <input type="email" name="email" maxlength="255" required><br>
    <input type="submit" value="Create">
</form>
</body>
</html>
