<!DOCTYPE html>
<html lang="en">

<head>
    <link rel="stylesheet" href="css.css">
</head>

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
            $pdo = new PDO("pgsql:host=postgres;port=5432;dbname=ilyassdb", "postgres", "ilyassdb");
            try {
                if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["add-new-vehicule"])) {
                    if ($_POST["immatriculation"] != "" && $_POST["marque"] != "" && $_POST["modele"] != "" && $_POST["prix_jour_centimes"] != "") {
                        $immatriculation = $_POST["immatriculation"];

                        $PDOStatement = $pdo->prepare("select 1 from vehicule where immatriculation=?");
                        $PDOStatement->execute([$immatriculation]);
                        $selected = $PDOStatement->fetch(PDO::FETCH_ASSOC);
                        if ($selected == 0) {
                            $pdo->prepare("insert into vehicule (immatriculation, marque, modele, prix_jour_centimes) values (?, ?, ?, ?)")->execute([$immatriculation, $_POST["marque"], $_POST["modele"], $_POST["prix_jour_centimes"]]);
                        }
                    }
                }
            } catch (PDOException $e) {
                error_log($e);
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
                $selected = $pdo->query("select * from vehicule order by id desc");
                if ($selected->rowCount() != 0) {
                    while ($veh = $selected->fetch(PDO::FETCH_ASSOC)) {
                        echo "<tr>";
                        echo "<td>$veh[id]</td>";
                        echo "<td>$veh[immatriculation]</td>";
                        echo "<td>$veh[marque]</td>";
                        echo "<td>$veh[modele]</td>";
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