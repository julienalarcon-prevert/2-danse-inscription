<?php
require_once '../db_config.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $stmt = $pdo->prepare("SELECT somme_totale, nbr_espece, especes_versees FROM adherents WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $adherent = $stmt->fetch();

    if ($adherent) {
        $totalDu = (float)$adherent['somme_totale'];
        $nbrEcheances = (int)($adherent['nbr_espece'] ?? 1);
        $dejaVerse = (float)($adherent['especes_versees'] ?? 0);

        if ($nbrEcheances > 0) {
            $montantMensualite = $totalDu / $nbrEcheances;
            $nouveauTotal = $dejaVerse + $montantMensualite;

            if ($nouveauTotal > $totalDu + 0.01) {
                $nouveauTotal = $totalDu;
            }

            $update = $pdo->prepare("UPDATE adherents SET especes_versees = :nouveau WHERE id = :id");
            $update->execute([
                ':nouveau' => $nouveauTotal,
                ':id' => $id
            ]);
        }
    }
}

header('Location: gestion_especes.php');
exit();