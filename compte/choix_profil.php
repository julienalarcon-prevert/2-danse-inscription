<?php
session_start();
if (!isset($_SESSION['choix_multiples'])) {
    header('Location: index.php');
    exit();
}

if (isset($_GET['id'])) {
    $_SESSION['adherent_id'] = $_GET['id'];
    unset($_SESSION['choix_multiples']);
    header('Location: tableau_de_bord.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Choisir un enfant</title>
    <link rel="stylesheet" href="../style.css">
    <style>
        body { background: #f4f7f9; display: flex; justify-content: center; align-items: center; height: 100vh; font-family: sans-serif; }
        .card { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); width: 350px; text-align: center; }
        .btn-child { display: block; padding: 15px; margin: 10px 0; background: #3498db; color: white; text-decoration: none; border-radius: 5px; font-weight: bold; transition: 0.3s; }
        .btn-child:hover { background: #2c3e50; }
    </style>
</head>
<body>
    <div class="card">
        <h3>Plusieurs profils trouvés</h3>
        <p>Sélectionnez l'adhérent à consulter :</p>
        <?php foreach ($_SESSION['choix_multiples'] as $u): ?>
            <a href="?id=<?= $u['id'] ?>" class="btn-child">
                <?= htmlspecialchars($u['prenom']) ?> (<?= htmlspecialchars($u['groupe']) ?>)
            </a>
        <?php endforeach; ?>
        <a href="index.php" style="color: #7f8c8d; font-size: 13px; text-decoration: none;">← Retour</a>
    </div>
</body>
</html>