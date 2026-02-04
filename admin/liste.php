<?php
require_once '../db_config.php';

$filter_group = isset($_GET['filter_group']) ? $_GET['filter_group'] : '';
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

$query = "SELECT * FROM adherents WHERE 1=1";
$params = [];

if (!empty($filter_group)) {
    $query .= " AND groupe = :groupe";
    $params[':groupe'] = $filter_group;
}

if (!empty($search)) {
    $query .= " AND (nom LIKE :search OR prenom LIKE :search)";
    $params[':search'] = "%$search%";
}

$query .= " ORDER BY date_inscription DESC";
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$adherents = $stmt->fetchAll();

$total_prevu = 0;
$total_encaisse_reel = 0;
$total_adherents = count($adherents);

foreach ($adherents as $a) {
    $somme_adh = (float)($a['somme_totale'] ?? 0);
    $total_prevu += $somme_adh;
    
    if (($a['moyen_paiement'] ?? '') === 'especes') {
        $total_encaisse_reel += (float)($a['especes_versees'] ?? 0);
    } elseif (($a['moyen_paiement'] ?? '') === 'cheque') {
        $nbr_chq = (int)($a['nbr_cheques'] ?? 0);
        $encaisses = (int)($a['cheques_encaisses'] ?? 0);
        if ($nbr_chq > 0) {
            $valeur_unitaire = $somme_adh / $nbr_chq;
            $total_encaisse_reel += ($valeur_unitaire * $encaisses);
        }
    } else {
        $total_encaisse_reel += $somme_adh;
    }
}

$reste_a_percevoir = $total_prevu - $total_encaisse_reel;
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des Adhérents</title>
    <link rel="stylesheet" href="../style.css">
    <style>
        body { display: block; background-color: #f4f7f9; font-family: sans-serif; }
        .table-container { max-width: 1400px; margin: 20px auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 15px; margin-bottom: 25px; }
        .stat-card { background: #fff; padding: 15px; border-radius: 8px; border-left: 5px solid #ccc; box-shadow: 0 2px 4px rgba(0,0,0,0.05); }
        .stat-blue { border-left-color: #3498db; }
        .stat-green { border-left-color: #27ae60; }
        .stat-orange { border-left-color: #e67e22; }
        .stat-dark { border-left-color: #2c3e50; }
        .stat-label { font-size: 11px; color: #7f8c8d; text-transform: uppercase; font-weight: bold; display: block; }
        .stat-value { font-size: 22px; font-weight: bold; color: #2c3e50; margin-top: 5px; display: block; }

        .controls { display: flex; flex-wrap: wrap; gap: 20px; justify-content: space-between; align-items: center; margin-bottom: 20px; background: #eee; padding: 15px; border-radius: 5px; }
        
        .search-form { display: flex; gap: 10px; align-items: center; }
        .search-form input[type="text"] { padding: 8px; border: 1px solid #ccc; border-radius: 4px; min-width: 200px; }
        .btn-search { background: #3498db; color: white; border: none; padding: 8px 15px; border-radius: 4px; cursor: pointer; font-weight: bold; }

        table { width: 100%; border-collapse: collapse; font-size: 13px; }
        th { background-color: #3498db; color: white; padding: 12px; text-align: left; }
        td { padding: 10px; border-bottom: 1px solid #ddd; vertical-align: middle; }
        
        .badge-status { display: inline-block; padding: 4px 8px; border-radius: 4px; color: white; font-weight: bold; font-size: 10px; text-transform: uppercase; }
        .status-paid { background-color: #27ae60; }
        .status-partial { background-color: #f39c12; }
        .status-waiting { background-color: #e74c3c; }
        
        .btn-nav { text-decoration: none; font-weight: bold; padding: 8px 12px; border-radius: 4px; color: white; }
        .btn-add { background-color: #3498db; }
        .action-links { display: flex; gap: 5px; justify-content: flex-end; }
        .btn-action { padding: 5px 8px; border-radius: 4px; text-decoration: none; font-size: 11px; font-weight: bold; border: 1px solid; }
        .btn-delete { color: #e74c3c; border-color: #e74c3c; }
    </style>
</head>
<body>
<div class="table-container">
    <h2>👥 Gestion des Adhérents</h2>

    <div class="stats-grid">
        <div class="stat-card stat-blue">
            <span class="stat-label">Total Adhérents</span>
            <span class="stat-value"><?= $total_adherents ?></span>
        </div>
        <div class="stat-card stat-green">
            <span class="stat-label">Total Encaissé Réel</span>
            <span class="stat-value"><?= number_format($total_encaisse_reel, 2, ',', ' ') ?> €</span>
        </div>
        <div class="stat-card stat-orange">
            <span class="stat-label">Reste à percevoir</span>
            <span class="stat-value"><?= number_format($reste_a_percevoir, 2, ',', ' ') ?> €</span>
        </div>
        <div class="stat-card stat-dark">
            <span class="stat-label">Prévisionnel (CA)</span>
            <span class="stat-value"><?= number_format($total_prevu, 2, ',', ' ') ?> €</span>
        </div>
    </div>

    <div class="controls">
        <div style="display: flex; gap: 10px; align-items: center;">
            <a href="../index.php" class="btn-nav btn-add">+ Inscription</a>
            <a href="gestion_cheques.php" style="color: #27ae60; text-decoration: none; font-weight: bold; padding: 0 10px;">📊 Chèques</a>
            <a href="gestion_especes.php" style="color: #e67e22; text-decoration: none; font-weight: bold; padding: 0 10px;">💵 Espèces</a>
            <a href="export_liste.php" style="color: #9b59b6; text-decoration: none; font-weight: bold; padding: 0 10px;">📋 Liste Catégories</a>
        </div>
    
        <form method="GET" class="search-form">
            <input type="text" name="search" placeholder="Rechercher un nom..." value="<?= htmlspecialchars($search) ?>">
            
            <select name="filter_group" onchange="this.form.submit()" style="padding: 7px; border-radius: 4px; border: 1px solid #ccc;">
                <option value="">Tous les groupes</option>
                <option value="baby" <?= $filter_group == 'baby' ? 'selected' : '' ?>>Baby</option>
                <option value="junior" <?= $filter_group == 'junior' ? 'selected' : '' ?>>Junior</option>
                <option value="adulte" <?= $filter_group == 'adulte' ? 'selected' : '' ?>>Adulte</option>
            </select>
            
            <button type="submit" class="btn-search">Filtrer</button>
            <?php if(!empty($search) || !empty($filter_group)): ?>
                <a href="liste.php" style="color: #e74c3c; font-size: 12px; text-decoration: none;">✖ Effacer</a>
            <?php endif; ?>
        </form>
    </div>

    <table>
        <thead>
            <tr>
                <th>Nom & Prénom</th>
                <th>Groupe</th>
                <th>Responsable / Tel</th>
                <th>Paiement</th>
                <th>Statut</th>
                <th>Total</th>
                <th style="text-align: right;">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($adherents as $a): ?>
            <tr>
                <td><strong><?= htmlspecialchars($a['nom'] ?? '') ?></strong> <?= htmlspecialchars($a['prenom'] ?? '') ?></td>
                <td><span style="text-transform: capitalize;"><?= htmlspecialchars($a['groupe'] ?? '') ?></span></td>
                <td>
                    <small>
                        <strong><?= htmlspecialchars(!empty($a['responsable_legal']) ? $a['responsable_legal'] : 'Lui-même') ?></strong><br>
                        <?= htmlspecialchars($a['telephone'] ?? 'N/A') ?>
                    </small>
                </td>
                <td style="text-transform: capitalize; font-size: 11px; color: #7f8c8d;">
                    <?= htmlspecialchars($a['moyen_paiement'] ?? '') ?>
                </td>
                <td>
                    <?php 
                    $moyen = $a['moyen_paiement'] ?? '';
                    if ($moyen == 'cheque') {
                        $total = (int)($a['nbr_cheques'] ?? 0);
                        $faits = (int)($a['cheques_encaisses'] ?? 0);
                        if($total > 0 && $faits >= $total) echo '<span class="badge-status status-paid">Payé</span>';
                        elseif($faits > 0) echo '<span class="badge-status status-partial">'.$faits.'/'.$total.'</span>';
                        else echo '<span class="badge-status status-waiting">Attente</span>';
                    } 
                    elseif ($moyen == 'especes') {
                        $du = (float)($a['somme_totale'] ?? 0);
                        $verse = (float)($a['especes_versees'] ?? 0);
                        if($verse >= ($du - 0.1)) echo '<span class="badge-status status-paid">Payé</span>';
                        elseif($verse > 0) echo '<span class="badge-status status-partial">En cours</span>';
                        else echo '<span class="badge-status status-waiting">Attente</span>';
                    } else {
                        echo '<span class="badge-status status-paid">Payé</span>';
                    }
                    ?>
                </td>
                <td><strong><?= number_format($a['somme_totale'] ?? 0, 2, ',', ' ') ?>€</strong></td>
                <td style="text-align: right;">
                    <div class="action-links">
                        <a href="delete.php?id=<?= $a['id'] ?>" class="btn-action btn-delete" onclick="return confirm('Supprimer ?')">Supprimer</a>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php if(empty($adherents)): ?>
                <tr><td colspan="7" style="text-align: center; padding: 20px; color: #7f8c8d;">Aucun résultat trouvé.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
</body>
</html>