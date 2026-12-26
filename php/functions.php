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
    $PDOStatement->execute([strtoupper($immatriculation)]);

    $val = $PDOStatement->fetch();

    return !$val ? false : true;
}

function insertVehicule(string $immatriculation, string $marque, string $modele, string $prix)
{
    $PDOStatement = db()->prepare("insert into vehicule (immatriculation, marque, modele, prix_jour_centimes) values (?, ?, ?, ?)");
    $PDOStatement->execute([strtoupper($immatriculation), $marque, $modele, $prix]);
}

function validVehiculeColumn(string $column_name)
{
    return in_array($column_name, ["immatriculation", "marque", "modele", "prix_jour_centimes"]);
}

function existsVehicule(string $id)
{
    $id_num = (int) $id;
    $PDOStatement = db()->prepare("select 1 from vehicule where id=?");
    $PDOStatement->execute([$id_num]);
    $val = $PDOStatement->fetch();

    return !$val ? false : true;
}

function updateImmatriculation(string $id, string $new_value)
{
    $id_num = (int) $id;
    $PDOStatement = db()->prepare("update vehicule set immatriculation=? where id=?");
    $PDOStatement->execute([strtoupper($new_value), $id_num]);
}

function updateMarque(string $id, string $new_value)
{
    $id_num = (int) $id;
    $PDOStatement = db()->prepare("update vehicule set marque=? where id=?");
    $PDOStatement->execute([$new_value, $id_num]);
}

function updateModele(string $id, string $new_value)
{
    $id_num = (int) $id;
    $PDOStatement = db()->prepare("update vehicule set modele=? where id=?");
    $PDOStatement->execute([$new_value, $id_num]);
}

function updatePrixJour(string $id, string $new_value)
{
    $id_num = (int) $id;
    $PDOStatement = db()->prepare("update vehicule set prix_jour_centimes=? where id=?");
    $PDOStatement->execute([$new_value, $id_num]);
}


function vehiculeHasReservations(string $id)
{
    $id_num = (int) $id;
    $PDOStatement = db()->prepare("select 1 from  reservation where vehicule_id=?");
    $PDOStatement->execute([$id_num]);
    $val = $PDOStatement->fetch();
    return !$val ? false : true;
}

function deleteVehicule(string $id)
{
    $id_num = (int) $id;
    $PDOStatement = db()->prepare("delete from vehicule where id=?");
    $PDOStatement->execute([$id_num]);
}


// reservation ------------------------------
function isDateValid(string $date_debut): bool
{
    if (!preg_match("/^[0-9]{4}-[0-9]{2}-[0-9]{2}$/", $date_debut) == 1) {
        return false;
    }

    try {
        new dateTime($date_debut);
        return true;
    } catch (Exception $e) {
        return false;
    }
}

function isPeriodValid(string $date_debut, string $date_fin)
{
    return $date_debut < $date_fin;
}

function isCautionValid(string $caution)
{
    if (!ctype_digit($caution)) {
        return false;
    }
    $num = (int) $caution;
    return $num >= 0 && $num <= 500000;
}

function isStatutValid($statut)
{
    return in_array($statut, ["en_attente", "confirmee", "en_cours", "terminee", "annulee"]);
}

function clientHasReservationOnDate(string $client_id, string $date_debut)
{
    $id_num = (int) $client_id;
    $PDOStatement = db()->prepare("select * from reservation where date_debut=? and client_id=?;");
    $PDOStatement->execute([$date_debut, $id_num]);
    $val = $PDOStatement->fetch();
    return !$val ? false : true;
}

function isVehiculeAvailable(string $vehicule_id, string $date_debut, string $date_fin)
{
    $id_num = (int) $vehicule_id;
    $PDOStatement = db()->prepare("
        select 1 from reservation
        left join vehicule on vehicule.id = reservation.vehicule_id
        where vehicule_id=?
        and ?>date_debut and ?<date_fin and statut <> 'annulee'
        ;
    ");
    $PDOStatement->execute([$id_num, $date_fin, $date_debut]);
    $val = $PDOStatement->fetch();
    return $val == false;
}

function insertReservation(string $client_id, string $vehicule_id, string $date_debut, string $date_fin, string $prix, string $caution, string $statut)
{
    $PDOStatement = db()->prepare("
        insert into reservation
        (client_id, vehicule_id, date_debut, date_fin, prix_jour_centimes, caution_centimes, statut)
        values (?, ?, ?, ?, ?, ?, ?)
    ");
    $PDOStatement->execute([(int) $client_id, (int) $vehicule_id, $date_debut, $date_fin, (int) $prix, (int) $caution, $statut]);
}

function existsReservation(string $id)
{
    $num = (int) $id;
    if ($num > 2147483647) {
        return false;
    }
    $PDOStatement = db()->prepare("select 1 from reservation where id=?");
    $PDOStatement->execute([$num]);
    $val = $PDOStatement->fetch();
    return !$val ? false : true;
}

function updateStatut(string $id, string $new_statut)
{
    $num = (int) $id;
    $PDOStatement = db()->prepare("update reservation set statut=? where id=?");
    $PDOStatement->execute([$new_statut, $num]);
}

// entretien ----------------------------------
function isCoutValid(string $cout): bool
{
    return ctype_digit($cout) !== false;
}

function insertEntretien(string $vehicule_id, string $type, string $date_prevue, string $cout)
{
    $id_num = (int) $vehicule_id;
    $PDOStatement = db()->prepare("insert into entretien (vehicule_id, type, date_prevue, cout_centimes) values (?, ?, ?, ?)");
    $PDOStatement->execute([$id_num, $type, $date_prevue, (int) $cout]);
}

function isMontantValid(string $montant, string $reservation_id)
{
    $id_num = (int) $reservation_id;


    // paiements already paied
    $PDOStatement = db()->prepare("select SUM(montant_centimes) as t from paiement where reservation_id= ?;");
    $PDOStatement->execute([$id_num]);
    $total = $PDOStatement->fetch();


    //
    $PDOStatement = db()->prepare("select prix_jour_centimes * (date_fin - date_debut) as pt from reservation where id= ?;");
    $PDOStatement->execute([$id_num]);

    $val = $PDOStatement->fetch();

    return (int) $montant > 0 && (int) $montant <= $val["pt"] - $total['t'];

}

function isModeValid(string $mode): bool
{
    return in_array($mode, ["especes", "carte", "virement"]);
}

function insertPaiement(string $reservation_id, string $date_paiement, string $montant, string $mode)
{
    $PDOStatement = db()->prepare("insert into paiement (reservation_id, date_paiement, montant_centimes, mode) values (?, ?, ?, ?)");
    $PDOStatement->execute([(int) $reservation_id, $date_paiement, (int) $montant, $mode]);
}
