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
        <h1> clients: </h1>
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

            require "functions.php";

            try {
                if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["add-new-client"])) {
                    $nom = $_POST['nom'];
                    $prenom = $_POST['prenom'];
                    $tel = $_POST["telephone"];

                    if (emptyFeildExists([$nom, $prenom, $tel])) {
                        echo "<div class='error-message'>empty fields are invalid</div>";
                    } else if (!isNomValid($nom)) {
                        echo "<div class='error-message'>nom not valid</div>";
                    } else if (!isNomValid($prenom)) {
                        echo "<div class='error-message'>prenom not valid</div>";
                    } else if (!isTelephoneValid($tel)) {
                        echo "<div class='error-message'>telephone not valid</div>";
                    } else if (clientExistsByTelephone($tel)) {
                        echo "<div class='error-message'>client already exists</div>";
                    } else {
                        insertClinet($nom, $prenom, $tel);
                        echo "<div class='success-message'>added successfully</div>";
                    }
                }
            } catch (PDOException $e) {
                error_log("add error: $e");
                echo "<div>500 internal server error ...</div>";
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

                    $column_name = trim($_POST["column"]);
                    $id = trim($_POST["id_row"]);
                    $new_value = trim($_POST["new-value"]);


                    if (emptyFeildExists([$column_name, $id, $new_value])) {
                        echo "<div class='error-message'>all feilds are required</div>";
                    } else if (!validClientColumn($column_name)) {
                        echo "<div class='error-message'>column name not valid</div>";
                    } else if (!ctype_digit($id)) {
                        echo "<div class='error-message'> id not a valid number</div>";
                    } else if (!existsClient($id)) {
                        echo "<div class='error-message'>client not exists! please check an existing client id</div>";
                    } else {
                        switch ($column_name) {
                            case "nom":
                                if (!isNomValid($new_value)) {
                                    echo "<div class='error-message'>please write a valid (nom)</div>";
                                } else {
                                    updateName($id, $new_value);
                                }
                                break;
                            case "prenom":
                                if (!isNomValid($new_value)) {
                                    echo "<div class='error-message'>please write a valid (prenom)</div>";
                                } else {
                                    updatePrenom($id, $new_value);
                                }
                                break;
                            case "telephone":
                                if (!isTelephoneValid($new_value)) {
                                    echo "<div class='error-message'>please write a valid (telephone)</div>";
                                } else if (clientExistsByTelephone($new_value)) {
                                    echo "<div class='error-message'>telephone already exists</div>";
                                } else {
                                    updateTelephone($id, $new_value);
                                }
                                break;
                        }
                    }
                }
            } catch (PDOException $e) {
                error_log("update error: $e");
                echo "<div class='error-message'> 500 internal server error </div>";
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
                    $id = trim($_POST["delete_id"]);

                    if (!ctype_digit($id)) {
                        echo "<div class='error-message'> id not a valid number</div>";
                    } else if (!existsClient($id)) {
                        echo "<div class='error-message'> user not exits </div>";
                    } else {
                        deleteClient($id);
                    }
                }
            } catch (PDOException $e) {
                error_log("dete error: $e");
                echo "<div class='error-message'> user not exists, please validate ur input! </div>";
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

            try {
                $data = db()->query("select * from client order by id desc;");
                while ($clt = $data->fetch()) {
                    echo "<tr>";
                    echo "<td>" . ($clt['id'] ?? '-') . "</td>";
                    echo "<td>" . htmlspecialchars($clt['nom'] ?? '-') . "</td>";
                    echo "<td>" . htmlspecialchars($clt['prenom'] ?? '-') . "</td>";
                    echo "<td>" . htmlspecialchars($clt['telephone'] ?? '-') . "</td>";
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