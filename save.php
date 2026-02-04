<?php
require_once 'db_config.php';

$nom = $_POST['nom'] ?? '';
$prenom = $_POST['prenom'] ?? '';
$date_naissance = $_POST['date_naissance'] ?? null;
$taille_tshirt = $_POST['taille_tshirt'] ?? '';
$timidite = $_POST['timidite'] ?? 5;
$age = $_POST['age'] ?? 0;
$groupe = $_POST['groupe'] ?? '';
$adresse = $_POST['adresse'] ?? '';
$responsable = $_POST['responsable'] ?? '';
$telephone = $_POST['telephone_responsable'] ?? '';
$tel_adh = $_POST['telephone_adherent'] ?? '';
$email = $_POST['email'] ?? '';
$somme = $_POST['somme'] ?? 0;
$paiement = $_POST['paiement'] ?? '';
$aide_type = $_POST['aide_type'] ?? 'aucun';
$aide_code = $_POST['aide_code'] ?? '';

$droit_image = isset($_POST['droit_image']) ? 1 : 0;
$accept_reglement = isset($_POST['accept_reglement']) ? 1 : 0;

// On récupère le nombre envoyé par le formulaire
$nbr_saisi = isset($_POST['nbr_echeances']) ? (int)$_POST['nbr_echeances'] : 1;

// On dispatch dans la bonne colonne pour la BDD
$nbr_cheques = ($paiement === 'cheque') ? $nbr_saisi : 0;
$nbr_espece = ($paiement === 'especes') ? $nbr_saisi : 0;

// Si c'est un paiement direct (CB/Virement), on met 1 par défaut dans nbr_espece pour la cohérence
if ($paiement !== 'cheque' && $paiement !== 'especes') {
    $nbr_cheques = 0;
    $nbr_espece = 1; 
}

$sql = "INSERT INTO adherents (
    nom, prenom, date_naissance, taille_tshirt, timidite, age, groupe, 
    adresse, responsable_legal, telephone, telephone_adherent, 
    email, somme_totale, moyen_paiement, nbr_cheques, nbr_espece, 
    aide_type, aide_code, droit_image, accept_reglement, date_inscription
) VALUES (
    :nom, :prenom, :date_naissance, :taille_tshirt, :timidite, :age, :groupe, 
    :adresse, :responsable, :telephone, :tel_adh, 
    :email, :somme, :paiement, :nbr_chq, :nbr_esp, 
    :aide_type, :aide_code, :droit_image, :accept_reglement, NOW()
)";

$stmt = $pdo->prepare($sql);
$stmt->execute([
    ':nom' => $nom,
    ':prenom' => $prenom,
    ':date_naissance' => $date_naissance,
    ':taille_tshirt' => $taille_tshirt,
    ':timidite' => $timidite,
    ':age' => $age,
    ':groupe' => $groupe,
    ':adresse' => $adresse,
    ':responsable' => $responsable,
    ':telephone' => $telephone,
    ':tel_adh' => $tel_adh,
    ':email' => $email,
    ':somme' => $somme,
    ':paiement' => $paiement,
    ':nbr_chq' => $nbr_cheques,
    ':nbr_esp' => $nbr_espece,
    ':aide_type' => $aide_type,
    ':aide_code' => $aide_code,
    ':droit_image' => $droit_image,
    ':accept_reglement' => $accept_reglement
]);

header('Location: index.php?status=success');