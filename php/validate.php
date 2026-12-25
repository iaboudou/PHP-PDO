<?php

// global  ----------------------------------------------

function db(): PDO
{
    $pdo = new PDO("pgsql:host=postgres;port=5432;dbname=ilyassdb", "postgres", "ilyassdb", [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    return $pdo;
}

function emptyFeildExists(array $feilds): bool
{
    foreach ($feilds as $feild) {
        if (trim($feild) == "") {
            return true;
        }
    }
    return false;
}

// clients ------------------------------------------------
function isNomValid(string $nom): bool
{
    $nom = trim($nom);
    return mb_strlen($nom) >= 2 && mb_strlen($nom) <= 40;
}

function isTelephoneValid(string $tel): bool
{
    $tel = str_replace(' ', '', $tel);
    return preg_match('/^06[0-9]{8}$/', $tel) == 1;
}

function clientExistsByTelephone(string $tel): bool
{
    $tel = str_replace(' ', '', $tel);
    $PDOStatement = db()->prepare("select 1 from client where telephone = ?");
    $PDOStatement->execute([$tel]);

    $exists = $PDOStatement->fetch();
    return $exists == false ? false : true;
}

function insertClinet(string $nom, string $prenom, string $tel)
{
    $nom = trim($nom);
    $prenom = trim($prenom);
    $tel = str_replace(' ', '', $tel);

    $PDOStatement = db()->prepare("insert into client (nom, prenom, telephone) values (?, ?, ?)");
    $PDOStatement->execute([$nom, $prenom, $tel]);
}

function updateClientName(string $nom, string $tel)
{
    $PDOStatement = db()->prepare("update client set nom=? where telephone=?");
    $PDOStatement->execute([$nom, $tel]);
}

function validClientColumn(string $colName)
{
    return in_array($colName, ["nom", "prenom", "telephone"]);
}

function existsClient(string $id)
{
    $id_num = (int) $id;

    $PDOStatement = db()->prepare("select 1 from client where id=?");
    $PDOStatement->execute([$id_num]);

    $v = $PDOStatement->fetch();

    return $v == false ? false : true;
}

function updateName(string $id, string $new_value)
{
    $id_num = (int) $id;
    $PDOStatement = db()->prepare("update client set nom=? where id=?");
    $PDOStatement->execute([$new_value, $id_num]);
}


function updatePrenom(string $id, string $new_value)
{
    $id_num = (int) $id;
    $PDOStatement = db()->prepare("update client set prenom=? where id=?");
    $PDOStatement->execute([$new_value, $id_num]);
}

function updateTelephone(string $id, string $new_value)
{
    $new_value = str_replace(' ', '', $new_value);
    $id_num = (int) $id;
    $PDOStatement = db()->prepare("update client set telephone=? where id=?");
    $PDOStatement->execute([$new_value, $id_num]);
}

function deleteClient(string $id)
{
    $id_num = (int) $id;
    $PDOStatement = db()->prepare("delete from client where id=?");
    $PDOStatement->execute([$id_num]);
}

function clientHasReservations(int $idClient): bool
{
    $id_num = (int) $idClient;
    $PDOStatement = db()->prepare("select 1 from reservation where client_id=?");
    $PDOStatement->execute([$id_num]);

    $val = $PDOStatement->fetch();

    return $val == false ? false : true;
}


//  vehicule -------------------------------



function isImmatriculationValid(string $immatriculation)
{
    return preg_match("/^[0-9]+-[a-zA-Z]+-[0-9]+$/", $immatriculation) == 1;
}

function isPrixJourValid(string $prix)
{
    if (!ctype_digit($prix)) {
        return false;
    }
    $num = (int) $prix;
    return $num >= 20000 && $num <= 80000;
}


function vehiculeExistsByImmatriculation(string $immatriculation)
{

    $PDOStatement = db()->prepare("select 1 from vehicule where immatriculation=?");
    $PDOStatement->execute([$immatriculation]);

    $val = $PDOStatement->fetch();

    return !$val ? false : true;
}

function insertVehicule(string $immatriculation, string $marque, string $modele, string $prix)
{
    $PDOStatement = db()->prepare("insert into vehicule (immatriculation, marque, modele, prix_jour_centimes) values (?, ?, ?, ?)");
    $PDOStatement->execute([strtoupper($immatriculation), $marque, $modele, $prix]);
}