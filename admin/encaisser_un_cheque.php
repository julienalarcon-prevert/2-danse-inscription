<?php
require_once '../db_config.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // On ajoute +1 au compteur des chèques encaissés
    $sql = "UPDATE adherents SET cheques_encaisses = cheques_encaisses + 1 
            WHERE id = :id AND cheques_encaisses < nbr_cheques";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $id]);

    $sql2 = "UPDATE adherents_sauvegarde SET cheques_encaisses = cheques_encaisses + 1 
             WHERE id = :id AND cheques_encaisses < nbr_cheques";
    $stmt2 = $pdo->prepare($sql2);
    $stmt2->execute([':id' => $id]);
}

header('Location: gestion_cheques.php');
exit();
?>