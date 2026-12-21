<!DOCTYPE html>
<html lang="en">

<head>
    <style>
        .links {
            display: flex;
            gap: 20px;
        }

        .client-form {
            display: flex;
            flex-direction: column;
            width: 15rem;
            gap: 0.5rem;
        }

        th,
        td {
            border: 1px solid gray;
            padding: 4px 8px;
            text-align: left;
        }

        main {
            display: flex;
            gap: 2rem;
        }
    </style>
</head>

<body>
    <header>
        <h3> clients: </h3>
        <div class="links">
            <a href="vehicules.php">go to vehiculesss</a>
            <a href="reservations.php">go to reservations</a>
            <a href="reservation.php"> go to reservation</a>
        </div>
    </header>
    <br>


    <main>
        <!-- post new client -->
        <form method="POST">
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
            ?>
        </form>

        <!-- show clients  -->
        <table>
            <tr>
                <th>nom</th>
                <th>prenom</th>
                <th>telephone</th>
            </tr>
            <?php

            $data = $pdo->query("select * from client;");
            while ($clt = $data->fetch(PDO::FETCH_ASSOC)) {
                echo "<tr>";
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