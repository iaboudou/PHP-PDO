<!DOCTYPE html>
<html lang="en">

<head>
    <link rel="stylesheet" href="css.css">
</head>

<script>
    history.replaceState(null, "", location.href);
</script>

<body>
    <header>
        <h1> vehicules: </h1>
        <div class="links">
            <a href="clients.php">clients</a>
            <a href="reservations.php">reservations</a>
            <a href="entretien.php">entretien</a>
            <a href="paiement.php">paiement</a>
        </div>
    </header>
    <br>

    <main>
        <!-- post new vehicule -->
        <form method="POST">
            <div class="title">ADD:</div>
            <section class="client-form">
                <label for="immatriculation">immatriculation</label>
                <input name="immatriculation" id="immatriculation">

                <label for="marque">marque</label>
                <input name="marque" id="marque">

                <label for="modele">modele</label>
                <input name="modele" id="modele">

                <label for="prix_jour_centimes">prix jour (centimes)</label>
                <input type="number" name="prix_jour_centimes" id="prix_jour_centimes">

                <button type="submit" name="add-new-vehicule">add</button>
            </section>

            <?php
            require "validate.php";

            try {
                if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["add-new-vehicule"])) {
                    $immatriculation = trim($_POST["immatriculation"]);
                    $marque = trim($_POST["marque"]);
                    $modele = trim($_POST["modele"]);
                    $prix = trim($_POST["prix_jour_centimes"]);

                    if (emptyFeildExists([$immatriculation, $marque, $modele, $prix])) {
                        echo "<div class='error-message'>all feilds are required</div>";
                    } else if (!isImmatriculationValid($immatriculation)) {
                        echo "<div class='error-message'>immatriculation not valid</div>";
                    } else if (!isNomValid($marque)) {
                        echo "<div class='error-message'>marque not valid</div>";
                    } else if (!isNomValid($modele)) {
                        echo "<div class='error-message'>modele not valid</div>";
                    } else if (!isPrixJourValid($prix)) {
                        echo "<div class='error-message'>prix jour not valid</div>";
                    } else if (vehiculeExistsByImmatriculation($immatriculation)) {
                        echo "<div class='error-message'>vehicule already exists</div>";
                    } else {
                        insertVehicule($immatriculation, $marque, $modele, $prix);
                    }
                }
            } catch (PDOException $e) {
                error_log($e);
                echo "<div class='error-message'> 500 internal server </div>";
            }
            ?>
        </form>

        <!-- show vehicules -->
        <table>
            <tr>
                <th>id</th>
                <th>immatriculation</th>
                <th>marque</th>
                <th>modele</th>
                <th>prix jour (centimes)</th>
            </tr>
            <?php

            try {
                $selected = db()->query("select * from vehicule order by id desc");
                if ($selected->rowCount() != 0) {
                    while ($veh = $selected->fetch()) {
                        echo "<tr>";
                        echo "<td>$veh[id]</td>";
                        echo "<td>" . htmlspecialchars($veh["immatriculation"]) . "</td>";
                        echo "<td>" . htmlspecialchars($veh["marque"]) . "</td>";
                        echo "<td>" . htmlspecialchars($veh["modele"]) . "</td>";
                        echo "<td>$veh[prix_jour_centimes]</td>";
                        echo "</tr>";
                    }
                }
            } catch (PDOException $e) {
                error_log($e);
            }
            ?>
        </table>
    </main>
</body>

</html>