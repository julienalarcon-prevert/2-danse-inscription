<?php
require_once '../db_config.php';

$categorie = $_GET['categorie'] ?? '';

$sql = "SELECT * FROM adherents WHERE moyen_paiement = 'especes'";
$params = [];

if (!empty($categorie)) {
    $sql .= " AND groupe = :groupe";
    $params[':groupe'] = $categorie;
}

$sql .= " ORDER BY nom ASC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$adherents = $stmt->fetchAll();

$stmtGroups = $pdo->query("SELECT DISTINCT groupe FROM adherents WHERE moyen_paiement = 'especes'");
$groupes = $stmtGroups->fetchAll(PDO::FETCH_COLUMN);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Suivi des Espèces</title>
    <style>
        :root {
            --primary: #2c3e50;
            --accent: #e67e22;
            --success: #27ae60;
            --danger: #e74c3c;
            --bg: #f4f7f6;
        }

        body { font-family: 'Segoe UI', sans-serif; background-color: var(--bg); margin: 0; padding: 20px; color: var(--primary); }
        .container { max-width: 1000px; margin: 0 auto; }

        .header-box {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        }

        .filter-bar {
            background: white;
            padding: 15px 20px;
            border-radius: 12px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 15px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.03);
        }

        .filter-bar select {
            padding: 8px 12px;
            border-radius: 6px;
            border: 1px solid #cbd5e1;
            outline: none;
            min-width: 200px;
        }

        .card { background: white; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); overflow: hidden; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #f8fafc; color: #64748b; text-transform: uppercase; font-size: 0.75rem; padding: 15px 20px; text-align: left; border-bottom: 2px solid #edf2f7; }
        td { padding: 18px 20px; border-bottom: 1px solid #edf2f7; font-size: 0.95rem; }
        
        .name-cell { font-weight: 700; }
        .group-badge { font-size: 0.75rem; background: #e2e8f0; padding: 2px 8px; border-radius: 4px; color: #475569; }
        .amount-badge { background: #f1f5f9; padding: 5px 10px; border-radius: 6px; font-weight: 600; white-space: nowrap; }
        .status-pill { padding: 4px 12px; border-radius: 20px; font-size: 0.85rem; font-weight: 600; }
        .pending { background: #fff7ed; color: #9a3412; }
        .completed { background: #f0fdf4; color: #166534; }
        
        .btn-action {
            display: inline-block;
            background: var(--success);
            color: white;
            padding: 8px 16px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 600;
            border: none;
            cursor: pointer;
            transition: transform 0.2s, background 0.2s;
        }

        .btn-action:hover {
            background: #219150;
            transform: scale(1.05);
        }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
</head>
<body>

<div class="container">
    <div class="header-box">
        <h2>💵 Suivi des Espèces</h2>
        <a href="liste.php" style="text-decoration: none; color: #7f8c8d; font-weight: 600;">← Retour</a>
    </div>

    <div class="filter-bar">
        <strong>Filtrer par catégorie :</strong>
        <select onchange="location.href='?categorie=' + this.value">
            <option value="">Tous les groupes</option>
            <?php foreach ($groupes as $g): ?>
                <option value="<?= htmlspecialchars($g) ?>" <?= $categorie === $g ? 'selected' : '' ?>>
                    <?= ucfirst(htmlspecialchars($g)) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="card">
        <table>
            <thead>
                <tr>
                    <th>Adhérent</th>
                    <th>Échéancier</th>
                    <th>Progression</th>
                    <th>Reste</th>
                    <th style="text-align: right;">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($adherents as $a): 
                    $total = (float)$a['somme_totale'];
                    $nbr = (int)($a['nbr_espece'] ?? 1);
                    if ($nbr <= 0) $nbr = 1;

                    $mensualite = $total / $nbr;
                    $verse = (float)($a['especes_versees'] ?? 0);
                    
                    $nb_faits = ($mensualite > 0) ? round($verse / $mensualite) : 0;
                    $reste = $total - $verse;
                    $is_done = ($reste <= 0.05);
                ?>
                <tr>
                    <td>
                        <div class="name-cell"><?= htmlspecialchars($a['nom'] . ' ' . $a['prenom']) ?></div>
                        <span class="group-badge"><?= strtoupper(htmlspecialchars($a['groupe'])) ?></span>
                    </td>
                    <td>
                        <span class="amount-badge"><?= $nbr ?> x <?= number_format($mensualite, 2, ',', ' ') ?> €</span>
                    </td>
                    <td>
                        <span class="status-pill <?= $is_done ? 'completed' : 'pending' ?>">
                            <?= (int)$nb_faits ?> / <?= $nbr ?>
                        </span>
                    </td>
                    <td style="font-weight: 800; color: <?= $is_done ? 'var(--success)' : 'var(--danger)' ?>;">
                        <?= $is_done ? 'PAYÉ' : number_format($reste, 2, ',', ' ') . ' €' ?>
                    </td>
                    <td style="text-align: right;">
                        <?php if (!$is_done): ?>
                            <button class="btn-action" 
                                    onclick="confirmPayment('<?= $a['id'] ?>', '<?= addslashes($a['nom'] . ' ' . $a['prenom']) ?>')">
                                + Encaisser
                            </button>
                        <?php else: ?>
                            <span style="color: var(--success); font-weight: bold;">✅</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($adherents)): ?>
                    <tr><td colspan="5" style="text-align: center; padding: 40px; color: #94a3b8;">Aucun adhérent trouvé dans cette catégorie.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
function confirmPayment(id, nom) {
    Swal.fire({
        title: 'Confirmer le paiement',
        html: `Souhaitez-vous valider un versement en espèces pour <b>${nom}</b> ?`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#27ae60',
        cancelButtonColor: '#94a3b8',
        confirmButtonText: 'Oui, encaisser',
        cancelButtonText: 'Annuler',
        reverseButtons: true,
        showClass: {
            popup: 'animate__animated animate__zoomIn animate__faster'
        },
        hideClass: {
            popup: 'animate__animated animate__zoomOut animate__faster'
        }
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = `encaisser_espece.php?id=${id}`;
        }
    })
}
</script>

</body>
</html>