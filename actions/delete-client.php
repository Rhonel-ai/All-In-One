<?php
require_once '../config/database.php';
startSecureSession();

header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Non autorisé']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Méthode non autorisée']);
    exit();
}

$client_id = isset($_POST['client_id']) ? (int)$_POST['client_id'] : 0;

if ($client_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'ID client invalide']);
    exit();
}

try {
    $stmt = $pdo->prepare("DELETE FROM clients WHERE id = :id");
    $stmt->execute([':id' => $client_id]);

    if ($stmt->rowCount() > 0) {
        echo json_encode(['success' => true, 'message' => 'Client supprimé avec succès']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Client non trouvé']);
    }

} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Erreur lors de la suppression']);
}
?>