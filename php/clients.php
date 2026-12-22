<!DOCTYPE html>
<html lang="en">

<head>
    <link rel="stylesheet" href="css.css">
</head>

<body>
    <header>
        <h1> clients: </h1>
        <div class="links">
            <a href="vehicules.php">vehicules</a>
            <a href="reservations.php">reservations</a>
            <a href="entretien.php">entretien</a>
            <a href="paiement.php">paiement</a>
        </div>
    </header>
    <br>

    <main>
        <!-- post new client -->
        <form method="POST">
            <div class="title">ADD:</div>
            <section class="client-form">
                <label for="nom">nom</label>
                <input name="nom">

                <label for="prenom">prenom</label>
                <input name="prenom">

                <label for="telephone">telephone</label>
                <input name="telephone">

                <button type="submit" name="add-new-client">add</button>
            </section>
            <?php
            $pdo = new PDO("pgsql:host=postgres;port=5432;dbname=ilyassdb", "postgres", "ilyassdb");

            try {
                if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["add-new-client"])) {
                    $nom = htmlspecialchars($_POST['nom']);
                    $prenom = htmlspecialchars($_POST['prenom']);
                    $tel = $_POST["telephone"];

                    if ($nom != "" && $prenom != "" && $tel != "") {
                        $selected = $pdo->prepare("select 1 from client where telephone = ?");
                        $selected->execute([$tel]);

                        if ($selected->rowCount() == 0) {
                            $pdo->prepare("insert into client (nom, prenom, telephone) values (?, ?, ?)")->execute([$nom, $prenom, $tel]);
                        }
                    }
                }
            } catch (PDOException $e) {
                error_log("add error: $e");
            }
            ?>
        </form>

        <!-- update client -->
        <form method="POST">
            <div class="title">UPDATE</div>
            <section class="client-form">
                <label for="column">column name:</label>
                <input name="column" id="column">

                <label for="id_row">id:</label>
                <input name="id_row" id="id_row">

                <label for="new-value">new value:</label>
                <input name="new-value" id="new-value">

                <button type="submit" name="update-client">update</button>
            </section>
            <?php
            try {
                if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["update-client"])) {
                    $column_name = $_POST["column"];
                    $id = $_POST["id_row"];
                    $new_value = $_POST["new-value"];
                    if ($new_value != "") {
                        if (in_array($column_name, ["nom", "prenom", "telephone"])) {

                            $number = intval($id);
                            $PDOStatement = $pdo->query("select 1 from client where id=$number");

                            $val = $PDOStatement->fetch(PDO::FETCH_ASSOC);

                            if ($val !== false) {
                                $pdo->prepare("update client set $column_name=? where id=?")->execute([$new_value, $id]);
                            }
                        }
                    }
                }
            } catch (PDOException $e) {
                error_log("update error: $e");
            }
            ?>
        </form>


        <!-- delete client -->
        <form method="POST">
            <div class="title">DELETE</div>
            <section class="client-form">
                <label for="delete_id">id:</label>
                <input name="delete_id" id="delete_id">

                <button type="submit" name="delete-client">delete</button>
            </section>
            <?php

            try {
                if ($_SERVER["REQUEST_METHOD"] = "POST" && isset($_POST["delete-client"])) {
                    if ($_POST["delete_id"] != "") {
                        $pdo->prepare("delete from client where id=?")->execute([$_POST["delete_id"]]);
                    }
                }
            } catch (PDOException $e) {
                error_log("dete error: $e");
            }
            ?>
        </form>

        <!-- show clients  -->
        <table>
            <tr>
                <th>id</th>
                <th>nom</th>
                <th>prenom</th>
                <th>telephone</th>
            </tr>
            <?php

            $data = $pdo->query("select * from client order by id desc;");
            while ($clt = $data->fetch(PDO::FETCH_ASSOC)) {
                echo "<tr>";
                echo "<td>" . ($clt['id'] ?? '-') . "</td>";
                echo "<td>" . ($clt['nom'] ?? '-') . "</td>";
                echo "<td>" . ($clt['prenom'] ?? '-') . "</td>";
                echo "<td>" . ($clt['telephone'] ?? '-') . "</td>";
                echo "</tr>";
            }
            ?>
        </table>
    </main>
</body>

</html>