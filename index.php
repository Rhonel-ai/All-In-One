<?php

    require_once 'config/database.php';
    $pageTitle = 'Accueil - All in One';
    include 'includes/header.php';
    ?>

    <div class="landing-page">
        <div class="hero-section">
            <div class="logo-container">
                <h1 class="main-logo">All in One</h1>
                <p class="main-subtitle">Bienvenues</p>
            </div>
            
            <div class="hero-content">
                <h2 class="hero-title">Gérez vos clients et entreprises en toute simplicité</h2>
                <p class="hero-description">
                    Une plateforme complète pour centraliser toutes vos informations professionnelles
                </p>
                
                <div class="hero-features">
                    <div class="feature-item">
                        <span class="feature-icon">📊</span>
                        <p>Gestion centralisée</p>
                    </div>
                    <div class="feature-item">
                        <span class="feature-icon">🔍</span>
                        <p>Recherche rapide</p>
                    </div>
                    <div class="feature-item">
                        <span class="feature-icon">📱</span>
                        <p>Interface intuitive</p>
                    </div>
                </div>
                
                <div class="cta-buttons">
                    <a href="pages/login.php" class="btn btn-primary">Commencer maintenant</a>
                    <a href="pages/status.php" class="btn btn-secondary">Créer un compte</a>
                </div>
            </div>
        </div>
    </div>

<?php include 'includes/footer.php'; ?>