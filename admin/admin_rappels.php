<?php
require_once '../db_config.php';
$aujourdhui = date('d/m/Y');
$alertes = [];

$stmt = $pdo->query("SELECT * FROM adherents WHERE (moyen_paiement = 'cheque' AND cheques_encaisses < nbr_cheques) OR (moyen_paiement = 'especes' AND especes_versees < somme_totale)");
$adherents = $stmt->fetchAll();

foreach ($adherents as $a) {
    $date_inscription = strtotime($a['date_inscription']);
    $nbr_total = 1;
    $num_echeance = 1;
    $montant_du_jour = 0;
    $label = "Paiement";

    if ($a['moyen_paiement'] === 'especes') {
        $label = "Espèces";
        $nbr_total = (int)($a['nbr_espece'] ?? 1);
        if ($nbr_total <= 0) $nbr_total = 1;
        $montant_mensuel = $a['somme_totale'] / $nbr_total;
        $num_echeance = floor((float)$a['especes_versees'] / ($montant_mensuel > 0 ? $montant_mensuel : 1)) + 1;
        $montant_du_jour = $montant_mensuel;
    } 
    elseif ($a['moyen_paiement'] === 'cheque') {
        $label = "Chèque";
        $nbr_total = (int)($a['nbr_cheques'] ?? 1);
        if ($nbr_total <= 0) $nbr_total = 1;
        $num_echeance = (int)$a['cheques_encaisses'] + 1;
        $montant_du_jour = $a['somme_totale'] / $nbr_total;
    }

    if ($num_echeance > $nbr_total) continue;

    $date_echeance = date('d/m/Y', strtotime("+" . ($num_echeance - 1) . " month", $date_inscription));

    if ($date_echeance === $aujourdhui) {
        $alertes[] = [
            'nom' => $a['nom'] . " " . $a['prenom'],
            'type' => strtoupper($label),
            'detail' => "Mensualité " . $num_echeance . " / " . $nbr_total,
            'a_percevoir' => number_format($montant_du_jour, 2) . " €",
            'classe' => ($label === "Chèque") ? "badge-cheque" : "badge-especes"
        ];
    }
}
?>

<style>
    .dashboard-alerts { font-family: sans-serif; margin: 20px; }
    .alert-card { background: #fff; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); border: 1px solid #eee; }
    .alert-header { background: #f8fafc; padding: 15px; border-bottom: 1px solid #eee; display: flex; justify-content: space-between; }
    .alert-table { width: 100%; border-collapse: collapse; }
    .alert-table th { background: #f1f5f9; padding: 10px; text-align: left; font-size: 12px; color: #666; }
    .alert-table td { padding: 12px; border-bottom: 1px solid #f1f5f9; }
    .badge { padding: 4px 8px; border-radius: 4px; font-size: 10px; font-weight: bold; }
    .badge-cheque { background: #e0f2fe; color: #0369a1; }
    .badge-especes { background: #fef3c7; color: #92400e; }
    .amount-highlight { color: #e53e3e; font-weight: bold; }
</style>

<div class="dashboard-alerts">
    <div class="alert-card">
        <div class="alert-header">
            <h2>💰 CAISSE DU JOUR - <?= $aujourdhui ?></h2>
            <span><?= count($alertes) ?> Action(s)</span>
        </div>
        <?php if (empty($alertes)): ?>
            <div style="padding: 20px; text-align: center;">Aucun encaissement prévu.</div>
        <?php else: ?>
            <table class="alert-table">
                <thead>
                    <tr><th>Adhérent</th><th>Mode</th><th>Échéance</th><th style="text-align: right;">À PERCEVOIR</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($alertes as $alerte): ?>
                    <tr>
                        <td><?= htmlspecialchars($alerte['nom']) ?></td>
                        <td><span class="badge <?= $alerte['classe'] ?>"><?= $alerte['type'] ?></span></td>
                        <td><?= $alerte['detail'] ?></td>
                        <td style="text-align: right;"><span class="amount-highlight"><?= $alerte['a_percevoir'] ?></span></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>