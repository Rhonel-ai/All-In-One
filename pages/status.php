<?php
    require_once '../config/database.php';
    $pageTitle = 'Choisir votre statut - All in One';
    include '../includes/header.php';
?>

<div class="card-container">
    <div class="card active" id="status">
        <div class="card-header">
            <img src="<?php echo URL_ROOT; ?>/assets/images/logo.png" alt="Logo" style="height: 60px; width: auto; margin-bottom: 10px;">
            <p class="subtitle">All in One</p>
            <h2>Quel est votre statut ?</h2>
        </div>

        <div class="status-box">
            <a href="register-client.php" class="status">
                <span class="status-icon">👤</span>
                <p>Client</p>
                <span class="status-desc">Particulier</span>
            </a>
            <a href="register-company.php" class="status">
                <span class="status-icon">🏢</span>
                <p>Entreprise</p>
                <span class="status-desc">Organisme</span>
            </a>
        </div>

        <p class="bottom-text">
            Vous avez déjà un compte ?
            <a href="login.php"><span>Se connecter</span></a>
        </p>
    </div>
</div>

<?php include '../includes/footer.php'; ?>