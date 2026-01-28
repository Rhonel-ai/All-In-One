<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle : 'All in One'; ?></title>
    <!-- Lien vers ton CSS local -->
    <link rel="stylesheet" href="<?php echo URL_ROOT; ?>/assets/css/style.css">
    <!-- SweetAlert2 pour des alertes pros (déjà dans ton code) -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <div class="background"></div>

    <header class="main-header">
        <div class="container">
            <a href="<?php echo URL_ROOT; ?>/index.php" class="logo-link">
                <!-- Ton logo -->
                <img src="<?php echo URL_ROOT; ?>/assets/images/logo.png" alt="Logo" class="site-logo">
                <span class="site-name">All in One</span>
            </a>
            
            <nav class="main-nav">
                <ul>
                    <li><a href="<?php echo URL_ROOT; ?>/pages/dashboard.php">Tableau de bord</a></li>
                    <li><a href="<?php echo URL_ROOT; ?>/pages/login.php" class="btn-login">Connexion</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="container"> <!-- Début du contenu principal -->
