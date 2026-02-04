<?php
session_start();
require_once '../db_config.php';

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom']);
    $telephone = trim($_POST['telephone']);

    if (!empty($nom) && !empty($telephone)) {
        $stmt = $pdo->prepare("SELECT * FROM adherents WHERE LOWER(nom) = LOWER(:nom) AND telephone = :telephone");
        $stmt->execute(['nom' => $nom, 'telephone' => $telephone]);
        $results = $stmt->fetchAll();
        $user_count = count($results);

        if ($user_count === 1) {
            $_SESSION['adherent_id'] = $results[0]['id'];
            header('Location: tableau_de_bord.php');
            exit();
        } elseif ($user_count > 1) {
            $_SESSION['choix_multiples'] = $results;
            header('Location: choix_profil.php');
            exit();
        } else {
            $error = "Identifiants incorrects. Vérifiez le nom et le téléphone.";
        }
    } else {
        $error = "Veuillez remplir tous les champs.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion Adhérent - 2'DANSE</title>
    <link rel="stylesheet" href="../style.css">
    <style>
        body { background: #f4f7f9; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; font-family: sans-serif; }
        .login-card { background: white; padding: 40px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); width: 100%; max-width: 400px; text-align: center; }
        .logo-title { border-bottom: 2px solid #3498db; padding-bottom: 10px; margin-bottom: 20px; color: #2c3e50; font-size: 24px; font-weight: bold; }
        input { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; background: #f9f9f9; }
        button { width: 100%; padding: 12px; background: #3498db; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 16px; font-weight: bold; margin-top: 10px; }
        button:hover { background: #2980b9; }
        .error { color: #e74c3c; background: #fdeaea; padding: 10px; border-radius: 5px; font-size: 14px; margin-bottom: 15px; border: 1px solid #f5c6cb; }
    </style>
</head>
<body>

<div class="login-card">
    <div class="logo-title">Espace Adhérent</div>
    <p style="color: #7f8c8d; font-size: 14px; margin-bottom: 20px;">Accédez à votre reçu et suivi de paiement</p>
    
    <?php if($error): ?>
        <div class="error"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST">
        <input type="text" name="nom" placeholder="Nom (ex: Benisiti)" required>
        <input type="text" name="telephone" placeholder="Téléphone (ex: 0765894372)" required>
        <button type="submit">Se connecter</button>
    </form>
    
    <p style="margin-top: 20px; font-size: 12px; color: #bdc3c7;">Association 2'DANSE</p>
</div>

</body>
</html>