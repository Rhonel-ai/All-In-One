<?php

  // URL_ROOT
    define('URL_ROOT', '/all-in-one'); 

    // Configuration de la base de données
    define('DB_HOST', 'localhost');
    define('DB_NAME', 'all_in_one');
    define('DB_USER', 'root');
    define('DB_PASS', '');

    // Connexion à la base de données
    try {
        $pdo = new PDO(
            "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
            DB_USER,
            DB_PASS,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false
            ]
        );
    } catch (PDOException $e) {
        die("Erreur de connexion à la base de données : " . $e->getMessage());
    }

    // Fonction pour démarrer la session de manière sécurisée
    function startSecureSession() {
        if (session_status() === PHP_SESSION_NONE) {
            ini_set('session.cookie_httponly', 1);
            ini_set('session.use_only_cookies', 1);
            ini_set('session.cookie_secure', 0); // Mettre à 1 en HTTPS
            session_start();
        }
    }

    // Fonction pour vérifier si l'utilisateur est connecté
    function isLoggedIn() {
        startSecureSession();
        return isset($_SESSION['user_id']) && isset($_SESSION['user_type']);
    }

    // Fonction pour rediriger
    function redirect($page) {
        header("Location: $page");
        exit();
    }

    // Fonction pour nettoyer les données
    function sanitize($data) {
        return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
    }
?>