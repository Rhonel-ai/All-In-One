<?php
require_once '../config/database.php';
startSecureSession();

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Méthode non autorisée']);
    exit();
}

$nom_entreprise = sanitize($_POST['nom_entreprise'] ?? '');
$email = sanitize($_POST['email'] ?? '');
$telephone = sanitize($_POST['telephone'] ?? '');
$adresse = sanitize($_POST['adresse'] ?? '');
$password = $_POST['password'] ?? '';
$confirm_password = $_POST['confirm_password'] ?? '';

// Validation
if (empty($nom_entreprise) || empty($email) || empty($telephone) || empty($adresse) || empty($password)) {
    echo json_encode(['success' => false, 'message' => 'Tous les champs sont requis']);
    exit();
}

if ($password !== $confirm_password) {
    echo json_encode(['success' => false, 'message' => 'Les mots de passe ne correspondent pas']);
    exit();
}

if (strlen($password) < 6) {
    echo json_encode(['success' => false, 'message' => 'Le mot de passe doit contenir au moins 6 caractères']);
    exit();
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Email invalide']);
    exit();
}

try {
    // Vérifier si l'email existe déjà
    $stmt = $pdo->prepare("SELECT id FROM entreprises WHERE email = :email LIMIT 1");
    $stmt->execute([':email' => $email]);
    
    if ($stmt->fetch()) {
        echo json_encode(['success' => false, 'message' => 'Cet email est déjà utilisé']);
        exit();
    }

    // Vérifier aussi dans les clients
    $stmt = $pdo->prepare("SELECT id FROM clients WHERE email = :email LIMIT 1");
    $stmt->execute([':email' => $email]);
    
    if ($stmt->fetch()) {
        echo json_encode(['success' => false, 'message' => 'Cet email est déjà utilisé']);
        exit();
    }

    // Insérer la nouvelle entreprise
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO entreprises (nom_entreprise, email, telephone, adresse, mot_de_passe) VALUES (:nom_entreprise, :email, :telephone, :adresse, :password)");
    
    $stmt->execute([
        ':nom_entreprise' => $nom_entreprise,
        ':email' => $email,
        ':telephone' => $telephone,
        ':adresse' => $adresse,
        ':password' => $hashedPassword
    ]);

    // Connecter automatiquement l'utilisateur
    $_SESSION['user_id'] = $pdo->lastInsertId();
    $_SESSION['user_type'] = 'entreprise';
    $_SESSION['user_name'] = $nom_entreprise;

    echo json_encode(['success' => true, 'message' => 'Inscription réussie', 'redirect' => '../pages/dashboard.php']);

} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Erreur lors de l\'inscription']);
}
?>