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
            <a href="vehicules.php">vehicules</a>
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
            require "functions.php";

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
                        echo "<div class='success-message'>added successfully</div>";
                    }
                }
            } catch (PDOException $e) {
                error_log($e);
                echo "<div class='error-message'> 500 internal server </div>";
            }
            ?>
        </form>

        <!-- update vehicule -->
        <form method="POST">
            <div class="title">UPDATE</div>
            <section class="client-form">
                <label for="column">column name:</label>
                <input name="column" id="column">

                <label for="id_row">id:</label>
                <input name="id_row" id="id_row">

                <label for="new-value">new value:</label>
                <input name="new-value" id="new-value">

                <button type="submit" name="update-vehicule">update</button>
            </section>
            <?php
            try {
                if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["update-vehicule"])) {

                    $column_name = trim($_POST["column"]);
                    $id = trim($_POST["id_row"]);
                    $new_value = trim($_POST["new-value"]);

                    if (emptyFeildExists([$column_name, $id, $new_value])) {
                        echo "<div class='error-message'>all feilds are required</div>";
                    } else if (!validVehiculeColumn($column_name)) {
                        echo "<div class='error-message'>column name not valid</div>";
                    } else if (!ctype_digit($id)) {
                        echo "<div class='error-message'>id not a valid number</div>";
                    } else if (!existsVehicule($id)) {
                        echo "<div class='error-message'>vehicule not exists! please check an existing vehicule id</div>";
                    } else {
                        switch ($column_name) {
                            case "immatriculation":
                                if (!isImmatriculationValid($new_value)) {
                                    echo "<div class='error-message'>please write a valid (immatriculation)</div>";
                                } else if (vehiculeExistsByImmatriculation($new_value)) {
                                    echo "<div class='error-message'>immatriculation already exists</div>";
                                } else {
                                    updateImmatriculation($id, $new_value);
                                }
                                break;
                            case "marque":
                                if (!isNomValid($new_value)) {
                                    echo "<div class='error-message'>please write a valid (marque)</div>";
                                } else {
                                    updateMarque($id, $new_value);
                                }
                                break;
                            case "modele":
                                if (!isNomValid($new_value)) {
                                    echo "<div class='error-message'>please write a valid (modele)</div>";
                                } else {
                                    updateModele($id, $new_value);
                                }
                                break;
                            case "prix_jour_centimes":
                                if (!isPrixJourValid($new_value)) {
                                    echo "<div class='error-message'>please write a valid (prix_jour_centimes)</div>";
                                } else {
                                    updatePrixJour($id, $new_value);
                                }
                                break;
                        }
                    }
                }
            } catch (PDOException $e) {
                error_log("update error: $e");
                echo "<div class='error-message'>500 internal server error</div>";
            }
            ?>
        </form>

        <!-- delete vehicule -->
        <form method="POST">
            <div class="title">DELETE</div>
            <section class="client-form">
                <label for="delete_id">id:</label>
                <input name="delete_id" id="delete_id">

                <button type="submit" name="delete-vehicule">delete</button>
            </section>
            <?php
            try {
                if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["delete-vehicule"])) {
                    $id = trim($_POST["delete_id"]);

                    if (emptyFeildExists([$id])) {
                        echo "<div class='error-message'>id is required</div>";
                    } else if (!ctype_digit($id)) {
                        echo "<div class='error-message'>id not a valid number</div>";
                    } else if (!existsVehicule($id)) {
                        echo "<div class='error-message'>vehicule not exists</div>";
                    } else if (vehiculeHasReservations($id)) {
                        echo "<div class='error-message'>vehicule has reservations, can't delete</div>";
                    } else {
                        deleteVehicule($id);
                    }
                }
            } catch (PDOException $e) {
                error_log("delete error: $e");
                echo "<div class='error-message'>500 internal server error</div>";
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