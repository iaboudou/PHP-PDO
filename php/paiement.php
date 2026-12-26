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
        <h1> paiement: </h1>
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
        <!-- post new paiement -->
        <form method="POST">
            <div class="title">ADD:</div>
            <section class="client-form">
                <label for="reservation_id">reservation id</label>
                <input type="number" name="reservation_id" id="reservation_id">

                <label for="date_paiement">date paiement</label>
                <input type="text" name="date_paiement" id="date_paiement" placeholder="AAAA-MM-JJ" pattern="[0-9]{4}-[0-9]{2}-[0-9]{2}" title="AAAA-MM-JJ">

                <label for="montant_centimes">montant (centimes)</label>
                <input type="number" name="montant_centimes" id="montant_centimes">

                <label for="mode">mode</label>
                <select name="mode" id="mode">
                    <option value="especes">especes</option>
                    <option value="carte">carte</option>
                    <option value="virement">virement</option>
                </select>

                <button type="submit" name="add-new-paiement">add</button>
            </section>
            <?php
            try {
                if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["add-new-paiement"])) {
                    $reservation_id = trim($_POST["reservation_id"]);
                    $date_paiement = trim($_POST["date_paiement"]);
                    $montant = trim($_POST["montant_centimes"]);
                    $mode = trim($_POST["mode"]);

                    if (emptyFeildExists([$reservation_id, $date_paiement, $montant, $mode])) {
                        echo "<div class='error-message'>all feilds are required</div>";
                    } else if (!ctype_digit($reservation_id)) {
                        echo "<div class='error-message'>reservation id not a valid number</div>";
                    } else if (!existsReservation($reservation_id)) {
                        echo "<div class='error-message'>reservation not exists</div>";
                    } else if (!isDateValid($date_paiement)) {
                        echo "<div class='error-message'>date paiement not valid</div>";
                    } else if (!ctype_digit($montant)) {
                        echo "<div class='error-message'>montant not a valid number</div>";
                    } else if (!isMontantValid($montant, $reservation_id)) {
                        echo "<div class='error-message'>montant not valid</div>";
                    } else if (!isModeValid($mode)) {
                        echo "<div class='error-message'>mode not valid</div>";
                    } else {
                        insertPaiement($reservation_id, $date_paiement, $montant, $mode);
                        echo "<div class='success-message'>added successfully</div>";
                    }
                }
            } catch (PDOException $e) {
                error_log("add error: $e");
                echo "<div class='error-message'>500 internal server error</div>";
            }
            ?>
        </form>
    </main>
</body>

</html>
