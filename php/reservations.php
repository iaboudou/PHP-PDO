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
        <!-- post new reservation -->
        <form method="POST">
            <div class="title">ADD:</div>
            <section class="client-form">
                <label for="client_id">client id</label>
                <input type="number" name="client_id" id="client_id">

                <label for="vehicule_id">vehicule id</label>
                <input type="number" name="vehicule_id" id="vehicule_id">

                <label for="date_debut">date debut</label>
                <input type="text" name="date_debut" id="date_debut" placeholder="AAAA-MM-JJ"
                    pattern="[0-9]{4}-[0-9]{2}-[0-9]{2}" title="AAAA-MM-JJ">

                <label for="date_fin">date fin</label>
                <input type="text" name="date_fin" id="date_fin" placeholder="AAAA-MM-JJ"
                    pattern="[0-9]{4}-[0-9]{2}-[0-9]{2}" title="AAAA-MM-JJ">

                <label for="prix_jour_centimes">prix jour (centimes)</label>
                <input type="number" name="prix_jour_centimes" id="prix_jour_centimes">

                <label for="caution_centimes">caution (centimes)</label>
                <input type="number" name="caution_centimes" id="caution_centimes">

                <label for="statut">statut</label>
                <select name="statut" id="statut">
                    <option value="en_attente">en_attente</option>
                    <option value="confirmee">confirmee</option>
                    <option value="en_cours">en_cours</option>
                    <option value="terminee">terminee</option>
                    <option value="annulee">annulee</option>
                </select>

                <button type="submit" name="add-new-reservation">add</button>
            </section>

            <?php

            try {
                if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["add-new-reservation"])) {
                    $client_id = trim($_POST["client_id"]);
                    $vehicule_id = trim($_POST["vehicule_id"]);
                    $date_debut = trim($_POST["date_debut"]);
                    $date_fin = trim($_POST["date_fin"]);
                    $prix = trim($_POST["prix_jour_centimes"]);
                    $caution = trim($_POST["caution_centimes"]);
                    $statut = trim($_POST["statut"]);

                    if (emptyFeildExists([$client_id, $vehicule_id, $date_debut, $date_fin, $prix, $caution, $statut])) {
                        echo "<div class='error-message'>all feilds are required</div>";
                    } else if (!ctype_digit($client_id)) {
                        echo "<div class='error-message'>client id not a valid number</div>";
                    } else if (!existsClient($client_id)) {
                        echo "<div class='error-message'>client not exists</div>";
                    } else if (!ctype_digit($vehicule_id)) {
                        echo "<div class='error-message'>vehicule id not a valid number</div>";
                    } else if (!existsVehicule($vehicule_id)) {
                        echo "<div class='error-message'>vehicule not exists</div>";
                    } else if (!isDateValid($date_debut)) {
                        echo "<div class='error-message'>date debut not valid</div>";
                    } else if (!isDateValid($date_fin)) {
                        echo "<div class='error-message'>date fin not valid</div>";
                    } else if (!isPeriodValid($date_debut, $date_fin)) {
                        echo "<div class='error-message'>date fin should be after date debut</div>";
                    } else if (!isPrixJourValid($prix)) {
                        echo "<div class='error-message'>prix jour not valid</div>";
                    } else if (!isCautionValid($caution)) {
                        echo "<div class='error-message'>caution not valid</div>";
                    } else if (!isStatutValid($statut)) {
                        echo "<div class='error-message'>statut not valid</div>";
                    } else if (clientHasReservationOnDate($client_id, $date_debut)) {
                        echo "<div class='error-message'>client already has a reservation on this (date debut)</div>";
                    } else if (!isVehiculeAvailable($vehicule_id, $date_debut, $date_fin)) {
                        echo "<div class='error-message'>vehicule already reserved in this period</div>";
                    } else {
                        insertReservation($client_id, $vehicule_id, $date_debut, $date_fin, $prix, $caution, $statut);
                        echo "<div class='success-message'>added successfully</div>";
                    }
                }
            } catch (PDOException $e) {
                error_log("add error: $e");
                echo "<div class='error-message'>500 internal server error</div>";
            }

            ?>
        </form>

        <!-- update reservation statut -->
        <form method="POST">
            <div class="title">UPDATE STATUT</div>
            <section class="client-form">
                <label for="id_row">id:</label>
                <input type="number" name="id_row" id="id_row">

                <label for="new-statut">new statut:</label>
                <select name="new-statut" id="new-statut">
                    <option value="en_attente">en_attente</option>
                    <option value="confirmee">confirmee</option>
                    <option value="en_cours">en_cours</option>
                    <option value="terminee">terminee</option>
                    <option value="annulee">annulee</option>
                </select>
                <button type="submit" name="update-statut">update</button>
            </section>
            <?php
            try {
                if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["update-statut"])) {
                    $id = trim($_POST["id_row"]);
                    $new_statut = trim($_POST["new-statut"]);

                    if (emptyFeildExists([$id, $new_statut])) {
                        echo "<div class='error-message'>all feilds are required</div>";
                    } else if (!ctype_digit($id)) {
                        echo "<div class='error-message'>id not a valid number</div>";
                    } else if (!existsReservation($id)) {
                        echo "<div class='error-message'>reservation not exists</div>";
                    } else if (!isStatutValid($new_statut)) {
                        echo "<div class='error-message'>statut not valid</div>";
                    } else {
                        updateStatut($id, $new_statut);
                    }
                }
            } catch (PDOException $e) {
                error_log("update error: $e");
                echo "<div class='error-message'>500 internal server error</div>";
            }
            ?>
        </form>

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
                    echo "<td>" . htmlspecialchars($res['nom'] ?? '-') . "</td>";
                    echo "<td>" . htmlspecialchars($res['prenom'] ?? '-') . "</td>";
                    echo "<td>" . htmlspecialchars($res['immatriculation'] ?? '-') . "</td>";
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