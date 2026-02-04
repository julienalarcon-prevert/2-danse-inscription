<?php
require_once 'db_config.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // On met à jour le statut du chèque à 1 (Reçu)
    $sql = "UPDATE adherents SET cheque_donne = 1 WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $id]);

    // Même chose pour la table de sauvegarde pour être cohérent
    $sql2 = "UPDATE adherents_sauvegarde SET cheque_donne = 1 WHERE id = :id";
    $stmt2 = $pdo->prepare($sql2);
    $stmt2->execute([':id' => $id]);
}

// On redirige vers la page de gestion des chèques
header('Location: admin/gestion_cheques.php');
exit();
?>