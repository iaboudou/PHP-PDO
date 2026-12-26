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
        <h1> entretien: </h1>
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
        <!-- post new entretien -->
        <form method="POST">
            <div class="title">ADD:</div>
            <section class="client-form">
                <label for="vehicule_id">vehicule id</label>
                <input type="number" name="vehicule_id" id="vehicule_id">

                <label for="type">type</label>
                <input name="type" id="type">

                <label for="date_prevue">date prevue</label>
                <input type="text" name="date_prevue" id="date_prevue" placeholder="AAAA-MM-JJ"
                    pattern="[0-9]{4}-[0-9]{2}-[0-9]{2}" title="AAAA-MM-JJ">

                <label for="cout_centimes">cout (centimes)</label>
                <input type="number" name="cout_centimes" id="cout_centimes">

                <button type="submit" name="add-new-entretien">add</button>
            </section>
            <?php
            try {
                if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["add-new-entretien"])) {
                    $vehicule_id = trim($_POST["vehicule_id"]);
                    $type = trim($_POST["type"]);
                    $date_prevue = trim($_POST["date_prevue"]);
                    $cout = trim($_POST["cout_centimes"]);

                    if (emptyFeildExists([$vehicule_id, $type, $date_prevue, $cout])) {
                        echo "<div class='error-message'>all feilds are required</div>";
                    } else if (!ctype_digit($vehicule_id)) {
                        echo "<div class='error-message'>vehicule id not a valid number</div>";
                    } else if (!existsVehicule($vehicule_id)) {
                        echo "<div class='error-message'>vehicule not exists</div>";
                    } else if (!isNomValid($type)) {
                        echo "<div class='error-message'>type not valid</div>";
                    } else if (!isDateValid($date_prevue)) {
                        echo "<div class='error-message'>date prevue not valid</div>";
                    } else if (!isCoutValid($cout)) {
                        echo "<div class='error-message'>cout not valid</div>";
                    } else {
                        insertEntretien($vehicule_id, $type, $date_prevue, $cout);
                        echo "<div class='success-message'>added successfully</div>";
                    }
                }
            } catch (PDOException $e) {
                error_log("add error: $e");
                echo "<div class='error-message'>500 internal server error</div>";
            }
            ?>
        </form>

        <!-- show entretiens -->
        <table>
            <tr>
                <th>id</th>
                <th>vehicule immatriculation</th>
                <th>type</th>
                <th>date prevue</th>
                <th>cout (centimes)</th>
            </tr>
            <?php

            try {
                $data = db()->query(
                    "select entretien.id, vehicule.immatriculation, entretien.type,
                    entretien.date_prevue, entretien.cout_centimes
                    from entretien
                    left join vehicule on vehicule.id = entretien.vehicule_id
                    order by entretien.id desc;"
                );
                while ($ent = $data->fetch()) {
                    echo "<tr>";
                    echo "<td>" . ($ent['id'] ?? '-') . "</td>";
                    echo "<td>" . htmlspecialchars($ent['immatriculation'] ?? '-') . "</td>";
                    echo "<td>" . htmlspecialchars($ent['type'] ?? '-') . "</td>";
                    echo "<td>" . ($ent['date_prevue'] ?? '-') . "</td>";
                    echo "<td>" . ($ent['cout_centimes'] ?? '-') . "</td>";
                    echo "</tr>";
                }
            } catch (PDOException $e) {
                error_log("show error: $e");
                echo "<div class='error-message'>500 internal server error</div>";
            }
            ?>
        </table>
    </main>
</body>

</html>