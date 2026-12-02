<?php
require 'db_connection.php';
session_start();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Bet Platform</title>
</head>
<body>
    <h1>Welcome on the Platform</h1>
    
    <!-- Menu de navigation -->
    <nav>
        <a href="register.php">Create an account</a> | 
        <a href="login.php">Connect</a> | 
        <a href="propose_event.php">Propose an event</a> | 
        <a href="place_bet.php">Place a bet</a> | 
        <a href="resolve_event.php">Resolve an event</a>
    </nav>
    <hr>

    <?php if (isset($_SESSION['user_id'])): ?>
        <p>
            Connecté en tant qu'Utilisateur ID: <?php echo $_SESSION['user_id']; ?>
        </p>
    <?php endif; ?>

    <h2>Available Events</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Question</th>
            <th>Status</th>
            <th>End Date</th>
            <th>Odds</th>
        </tr>
        <?php
        $sql = "SELECT \* FROM \`EVENT\`"; 
        $retval = mysqli_query($dblink, $sql); 
        if (!$retval) 
            { die('Could not get data: ' . mysqli_error($dblink)); }

        // Vérification s'il y a des événements
        if ($retval && mysqli_num_rows($retval) > 0) {
            while ($row = mysqli_fetch_array($retval, MYSQLI_ASSOC)) {
                echo "<tr>";
                echo "<td>" . $row['ID'] . "</td>";
                echo "<td>" . htmlspecialchars($row['QUESTION'] ?? '') . "</td>";
                echo "<td>" . htmlspecialchars($row['STATUS'] ?? '') . "</td>";
                echo "<td>" . ($row['END_DATE'] ?? '') . "</td>";
                echo "<td>" . ($row['ODDS'] ?? 'N/A') . "</td>";
                echo "</tr>";
            }
        } else {
            // S'il n'y a pas encore d'événement, affichage d'un message
            echo "<tr><td colspan='5'>Aucun événement pour le moment.</td></tr>";
        }

        mysqli_close($dblink);
        ?>
    </table>
</body>
</html>