<?php
require_once '../config/database.php';
startSecureSession();

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Méthode non autorisée']);
    exit();
}

$email = sanitize($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

// Validation
if (empty($email) || empty($password)) {
    echo json_encode(['success' => false, 'message' => 'Tous les champs sont requis']);
    exit();
}

try {
    // Chercher dans la table clients
    $stmt = $pdo->prepare("SELECT * FROM clients WHERE email = :email LIMIT 1");
    $stmt->execute([':email' => $email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['mot_de_passe'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_type'] = 'client';
        $_SESSION['user_name'] = $user['prenom'] . ' ' . $user['nom'];
        echo json_encode(['success' => true, 'redirect' => '../pages/dashboard.php']);
        exit();
    }

    // Chercher dans la table entreprises
    $stmt = $pdo->prepare("SELECT * FROM entreprises WHERE email = :email LIMIT 1");
    $stmt->execute([':email' => $email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['mot_de_passe'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_type'] = 'entreprise';
        $_SESSION['user_name'] = $user['nom_entreprise'];
        echo json_encode(['success' => true, 'redirect' => '../pages/dashboard.php']);
        exit();
    }

    // Aucun utilisateur trouvé
    echo json_encode(['success' => false, 'message' => 'Email ou mot de passe incorrect']);

} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Erreur de connexion']);
}
?>