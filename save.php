<?php
require_once 'db_config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        $mode = $_POST['paiement'];
        $somme_totale = (float)$_POST['somme'];
        
        // On récupère la bonne valeur selon le mode de paiement
        $nbr_cheques = (isset($_POST['nbr_cheques']) && $mode === 'cheque') ? (int)$_POST['nbr_cheques'] : 1;
        $nbr_espece = (isset($_POST['nbr_espece']) && $mode === 'especes') ? (int)$_POST['nbr_espece'] : 1;

        // Gestion du premier versement espèces
        $especes_versees = 0;
        if ($mode === 'especes' && isset($_POST['paiement_remis'])) {
            $especes_versees = $somme_totale / ($nbr_espece > 0 ? $nbr_espece : 1);
        }

        $sql = "INSERT INTO adherents (
            nom, prenom, age, groupe, adresse, responsable_legal, 
            telephone, aide_type, aide_code, moyen_paiement, 
            somme_totale, nbr_cheques, nbr_espece, cheques_encaisses, 
            especes_versees, date_inscription
        ) VALUES (
            :nom, :prenom, :age, :groupe, :adresse, :resp, 
            :tel, :aide_t, :aide_c, :mode, 
            :somme, :nc, :ne, 0, :ev, NOW()
        )";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':nom'    => $_POST['nom'],
            ':prenom' => $_POST['prenom'],
            ':age'    => $_POST['age'],
            ':groupe' => $_POST['groupe'],
            ':adresse'=> $_POST['adresse'],
            ':resp'   => ($_POST['age'] < 18) ? $_POST['responsable'] : 'MAJEUR',
            ':tel'    => ($_POST['age'] >= 18) ? $_POST['telephone_adherent'] : $_POST['telephone_responsable'],
            ':aide_t' => $_POST['aide_type'],
            ':aide_c' => $_POST['aide_code'] ?? null,
            ':mode'   => $mode,
            ':somme'  => $somme_totale,
            ':nc'     => $nbr_cheques,
            ':ne'     => $nbr_espece,
            ':ev'     => $especes_versees
        ]);

        header("Location: index.php?status=success");
    } catch (PDOException $e) {
        die("Erreur de sauvegarde : " . $e->getMessage());
    }
}