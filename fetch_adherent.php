<?php
require_once 'db_config.php';

$q = isset($_GET['q']) ? trim($_GET['q']) : '';

if (!empty($q)) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM adherents WHERE nom LIKE :q OR prenom LIKE :q LIMIT 5");
        $stmt->execute([':q' => "%$q%"]);
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        header('Content-Type: application/json');
        echo json_encode($results);
    } catch (PDOException $e) {
        echo json_encode([]);
    }
}