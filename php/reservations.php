<!DOCTYPE html>
<html lang="en">

<head>
    <link rel="stylesheet" href="css.css">
</head>

<body>
    <header>
        <h1> reservations: </h1>
        <div class="links">
            <a href="clients.php">clients</a>
            <a href="vehicules.php">vehicules</a>
            <a href="reservations.php">reservations</a>
            <a href="entretien.php">entretien</a>
            <a href="paiement.php">paiement</a>
        </div>
    </header>
    <br>

    <?php
    require "functions.php";
    ?>



    <main>


        <!-- show reservation  -->
        <table>
            <tr>
                <th>id</th>
                <th>client nom</th>
                <th>client prenom</th>
                <th>vehicule immatriculation</th>
                <th>date debut</th>
                <th>date fin</th>
                <th>prix jour (centimes)</th>
                <th>caution (centimes)</th>
                <th>statut</th>
            </tr>
            <?php

            try {
                $data = db()->query(
                    "select reservation.id, client.nom, client.prenom, vehicule.immatriculation, 
                    reservation.date_debut, reservation.date_fin, reservation.prix_jour_centimes,
                    reservation.caution_centimes, reservation.statut
                    from reservation
                    left join client on client.id= reservation.client_id
                    left join vehicule on vehicule.id=vehicule_id
                    order by id desc;"
                );
                while ($res = $data->fetch()) {
                    echo "<tr>";
                    echo "<td>" . ($res['id'] ?? '-') . "</td>";
                    echo "<td>" . ($res['nom'] ?? '-') . "</td>";
                    echo "<td>" . ($res['prenom'] ?? '-') . "</td>";
                    echo "<td>" . ($res['immatriculation'] ?? '-') . "</td>";
                    echo "<td>" . ($res['date_debut'] ?? '-') . "</td>";
                    echo "<td>" . ($res['date_fin'] ?? '-') . "</td>";
                    echo "<td>" . ($res['prix_jour_centimes'] ?? '-') . "</td>";
                    echo "<td>" . ($res['caution_centimes'] ?? '-') . "</td>";
                    echo "<td>" . htmlspecialchars($res['statut'] ?? '-') . "</td>";
                    echo "</tr>";
                }
            } catch (PDOException $e) {
                echo "<div class='error-message'>500 internal server error </div>";
            }
            ?>
        </table>
    </main>
</body>

</html>