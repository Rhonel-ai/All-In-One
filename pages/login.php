
<?php
    require_once '../config/database.php';
    startSecureSession();

    // Rediriger si déjà connecté
    if (isLoggedIn()) {
        redirect('../pages/dashboard.php');
    }

    $pageTitle = 'Connexion - All in One';
    include '../includes/header.php';
?>

<div class="card-container">
    <div class="card active" id="login">

        <div class="card-header">
            <img src="<?php echo URL_ROOT; ?>/assets/images/logo.png" alt="Logo" style="height: 60px; width: auto; margin-bottom: 10px;">
            <p class="subtitle">All in One</p>
            <h2>Se connecter sur All in One</h2>
        </div>

        <form id="loginForm" method="POST" action="../actions/login-action.php">
            <div class="form-group">
                <label for="email">Adresse e-mail</label>
                <input type="email" id="email" name="email" placeholder="Entrez votre email" required>
            </div>

            <div class="form-group">
                <label for="password">Mot de passe</label>
                <input type="password" id="password" name="password" placeholder="********" required>
            </div>

            <a href="#" class="link">Mot de passe oublié ?</a>

            <button type="submit" class="btn btn-primary">Se connecter</button>

            <p class="bottom-text">
                Vous n'avez pas de compte ?
                <a href="status.php"><span>S'inscrire</span></a>
            </p>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>