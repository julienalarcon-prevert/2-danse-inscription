<?php
require_once '../db_config.php';

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    
    try {
        $sql = "DELETE FROM adherents WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':id' => $id]);
        
        header('Location: liste.php?status=deleted');
    } catch (PDOException $e) {
        die("Erreur lors de la suppression : " . $e->getMessage());
    }
} else {
    header('Location: liste.php');
}
exit();