<?php
require_once '../db_config.php';

$query = "SELECT * FROM adherents ORDER BY groupe ASC, nom ASC";
$stmt = $pdo->prepare($query);
$stmt->execute();
$adherents = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste par Catégorie</title>
    <link rel="stylesheet" href="../style.css">
    <style>
        body { background-color: #f4f7f9; font-family: sans-serif; padding: 20px; }
        .table-container { max-width: 1200px; margin: auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { background-color: #2c3e50; color: white; padding: 12px; text-align: left; font-size: 14px; }
        td { padding: 10px; border-bottom: 1px solid #ddd; font-size: 13px; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        .category-header { background-color: #ecf0f1; font-weight: bold; color: #2980b9; text-transform: uppercase; }
        .btn-print { background: #3498db; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; display: inline-block; margin-bottom: 20px; }
        @media print { .btn-print { display: none; } }
    </style>
</head>
<body>

<div class="table-container">
    <div style="display: flex; justify-content: space-between; align-items: center;">
        <h2>Répertoire des Adhérents par Catégorie</h2>
        <a href="#" onclick="window.print()" class="btn-print">🖨️ Imprimer la liste</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>Catégorie</th>
                <th>Nom & Prénom</th>
                <th>Adresse</th>
                <th>Responsable Légal</th>
                <th>Téléphone</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $current_cat = "";
            foreach ($adherents as $a): 
                if ($current_cat !== $a['groupe']): 
                    $current_cat = $a['groupe'];
            ?>
                <tr class="category-header">
                    <td colspan="5"><?= htmlspecialchars(strtoupper($current_cat)) ?></td>
                </tr>
            <?php endif; ?>
            <tr>
                <td><?= htmlspecialchars($a['groupe']) ?></td>
                <td><strong><?= htmlspecialchars($a['nom']) ?></strong> <?= htmlspecialchars($a['prenom']) ?></td>
                <td><?= htmlspecialchars($a['adresse'] ?? 'Non renseignée') ?></td>
                <td><?= htmlspecialchars($a['responsable_legal'] ?: 'Lui-même') ?></td>
                <td><?= htmlspecialchars($a['telephone']) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

</body>
</html>