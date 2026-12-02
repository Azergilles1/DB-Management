<?php
/*
  MENU.PHP
  Role       : Barre de liens en haut de page
  Acces      : inclus dans presque toutes les pages
  Tables     : lit user (pour le solde)
  A retenir  : les liens changent selon le profil connecte
*/
?>
<a href="index.php">Home</a> |
<?php
// Un user est-il connecte ?
if (isset($_SESSION['user_id'])) {
    echo "<a href='propose_event.php'>Propose an event</a> | ";
    echo "<a href='my_account.php'>My account</a> | ";
    echo "<a href='logout.php'>Log out</a>";

    // Solde du user, relu dans la base a chaque page (donc toujours a jour)
    $menu_id = $_SESSION['user_id'];
    $menu_res = mysqli_query($db, "SELECT * FROM user WHERE ID = $menu_id");
    $menu_user = mysqli_fetch_array($menu_res);
    echo " | {$menu_user['USERNAME']}: <b>{$menu_user['TOKEN_BALANCE']} tokens</b>";
} else if (isset($_SESSION['role'])) {
    $role = $_SESSION['role'];
    // Chaque role ne voit que ses liens ; ADMIN voit tout
    if ($role == 'MODERATOR' || $role == 'ADMIN') {
        echo "<a href='review_events.php'>Review events</a> | ";
        echo "<a href='resolve_event.php'>Resolve events</a> | ";
    }
    if ($role == 'AD_MANAGER' || $role == 'ADMIN') {
        echo "<a href='ads.php'>Ads</a> | ";
    }
    if ($role == 'ANALYST' || $role == 'ADMIN') {
        echo "<a href='dashboard.php'>Dashboard</a> | ";
    }
    if ($role == 'ADMIN') {
        echo "<a href='admin.php'>Staff</a> | ";
    }
    echo "<a href='logout.php'>Log out</a> (role: $role)";
} else {
    echo "<a href='register.php'>Create an account</a> | ";
    echo "<a href='login.php'>User log in</a> | ";
    echo "<a href='staff_login.php'>Staff log in</a>";
}
?>
<hr>
