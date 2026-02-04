<?php
session_start();
require_once '../db_config.php';

if (!isset($_SESSION['adherent_id'])) {
    header('Location: index.php');
    exit();
}

$stmt = $pdo->prepare("SELECT * FROM adherents WHERE id = :id");
$stmt->execute(['id' => $_SESSION['adherent_id']]);
$a = $stmt->fetch();

if (!$a) {
    header('Location: index.php');
    exit();
}

$valeur_aide = 0;
if ($a['aide_type'] === 'caf50') $valeur_aide = 50;
elseif ($a['aide_type'] === 'caf150') $valeur_aide = 150;
elseif ($a['aide_type'] === 'cjeune') $valeur_aide = 60;
elseif ($a['aide_type'] === 'pass_sport') $valeur_aide = 50;

$total_reel_adhesion = (float)$a['somme_totale'] + $valeur_aide;

$statut_paiement = "";
$classe_statut = "";

if ($a['moyen_paiement'] === 'especes') {
    $reste = $a['somme_totale'] - $a['especes_versees'];
    if ($reste <= 0) {
        $statut_paiement = "✅ Cotisation Espèces : RÉGLÉE EN TOTALITÉ";
        $classe_statut = "statut-vert";
    } else {
        $statut_paiement = "⚠️ Cotisation Espèces : RESTE " . number_format($reste, 2) . " € À RÉGLER";
        $classe_statut = "statut-orange";
    }
} else {
    if ($a['cheques_encaisses'] >= $a['nbr_cheques']) {
        $statut_paiement = "✅ Cotisation Chèques : TOUS LES CHÈQUES SONT ENCAISSÉS";
        $classe_statut = "statut-vert";
    } else {
        $statut_paiement = "⏳ Suivi de vos " . $a['nbr_cheques'] . " mensualités : " . $a['cheques_encaisses'] . " encaissée(s).<br>";
        
        $date_base = strtotime($a['date_inscription']);
        $echeancier = [];
        
        for ($i = 1; $i <= $a['nbr_cheques']; $i++) {
            $date_echeance = date('d/m/Y', strtotime("+" . ($i-1) . " month", $date_base));
            $style = ($i <= $a['cheques_encaisses']) ? "text-decoration: line-through; color: #27ae60;" : "";
            $statut_text = ($i <= $a['cheques_encaisses']) ? " (Encaissé)" : "";
            $echeancier[] = "<span style='$style'>Chèque $i : le $date_echeance $statut_text</span>";
        }
        
        $statut_paiement .= "<div style='font-size: 0.9em; margin-top: 5px;'>" . implode(" | ", $echeancier) . "</div>";
        $classe_statut = "statut-bleu";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mon Reçu - 2'DANSE</title>
    <link rel="stylesheet" href="../style.css">
    <style>
        body { background: #f0f2f5; font-family: sans-serif; padding: 20px; }
        .container { max-width: 850px; margin: auto; }
        .no-print-zone { background: white; padding: 20px; border-radius: 8px; margin-bottom: 20px; border-left: 5px solid #3498db; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .statut-bar { padding: 15px; border-radius: 8px; margin-bottom: 15px; font-weight: bold; text-align: center; line-height: 1.6; }
        .statut-vert { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .statut-orange { background: #fff3cd; color: #856404; border: 1px solid #ffeeba; }
        .statut-bleu { background: #d1ecf1; color: #0c5460; border: 1px solid #bee5eb; }
        .receipt-paper { background: white; padding: 60px; box-shadow: 0 0 15px rgba(0,0,0,0.1); min-height: 800px; color: #000; }
        .header-title { text-align: center; font-size: 26px; font-weight: bold; text-decoration: underline; margin-bottom: 50px; }
        .content { text-align: center; font-size: 19px; line-height: 2; }
        .amount-box { font-size: 24px; font-weight: bold; margin: 30px 0; display: block; }
        .footer-receipt { margin-top: 80px; font-size: 17px; }
        .signature-box { margin-top: 40px; }
        .btn-action { background: #27ae60; color: white; padding: 12px 20px; border: none; border-radius: 4px; cursor: pointer; text-decoration: none; font-weight: bold; }
        @media print {
            .no-print-zone, .logout-link, .statut-bar { display: none !important; }
            body { background: white; padding: 0; }
            .receipt-paper { box-shadow: none; padding: 20px; }
        }
    </style>
</head>
<body>

<div class="container">
    <div style="margin-bottom: 10px; overflow: hidden;">
        <a href="index.php" class="logout-link" style="float: right; color: #e74c3c; text-decoration: none;">❌ Déconnexion</a>
    </div>

    <div class="statut-bar <?= $classe_statut ?>">
        <?= $statut_paiement ?>
    </div>

    <div class="no-print-zone">
        <h3>Bonjour <?= htmlspecialchars($a['prenom']) ?></h3>
        <p>Voici votre reçu officiel pour la saison 2025/2026.</p>
        <p style="font-size: 14px; color: #666;">
            <strong>Rappel financier :</strong> 
            Cotisation totale : <?= number_format($total_reel_adhesion, 2) ?> € 
            <?php if($valeur_aide > 0): ?>
                (dont <?= $valeur_aide ?>€ déduits via aide <?= htmlspecialchars($a['aide_type']) ?>).
            <?php endif; ?>
        </p>
        <button onclick="window.print()" class="btn-action">🖨️ Imprimer le reçu</button>
    </div>

    <div class="receipt-paper">
        <div class="header-title">Facture 2’DANSE.</div>

        <div class="content">
            <p>Nous soussignons,<br>
            <strong>Mr ALARCON/PREVERT Julien, Président,</strong><br>
            et <strong>Mr ALARCON/PREVERT Franck Trésorier,</strong><br>
            De l ’Association <u>2’Danse</u></p>

            <p style="margin-top: 40px;">Déclarons avoir reçu la somme d’un montant de :</p>
            <span class="amount-box"><?= number_format($total_reel_adhesion, 2) ?> EUROS.</span>

            <p>De <strong><?= htmlspecialchars($a['responsable_legal']) ?></strong></p>

            <p style="margin-top: 30px;">Correspondant à l’adhésion et licence 2025 / 2026,</p>

            <p>Pour : <strong><?= htmlspecialchars($a['nom']) ?> <?= htmlspecialchars($a['prenom']) ?></strong></p>
            
            <div class="footer-receipt" style="text-align: left;">
                <p>Pour faire valoir ce que de droit.<br>
                Fait à Port De Bouc le : <?= date('d / m / Y', strtotime($a['date_inscription'])) ?></p>
                
                <div class="signature-box">
                    <p style="font-size: 14px;">ALARCON PREVERT Julien en qualité de président de l’association :</p>
                    <div style="margin-top: 10px;">
                        <img src="../signature.png" alt="Signature" style="width: 120px; height: auto; opacity: 0.8;">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>