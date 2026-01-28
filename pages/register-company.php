<?php
    require_once '../config/database.php';
    $pageTitle = 'Inscription Entreprise - All in One';
    include '../includes/header.php';
?>

<div class="card-container">
    <div class="card active" id="register-company">

        <div class="card-header">
            <img src="<?php echo URL_ROOT; ?>/assets/images/logo.png" alt="Logo" style="height: 60px; width: auto; margin-bottom: 10px;">
            <p class="subtitle">All in One</p>
            <h2>Créer un compte</h2>
        </div>

        <div class="tabs">
            <a href="register-client.php"><span>Particulier</span></a>
            <span class="active">Organisme</span>
        </div>

        <form id="registerCompanyForm" method="POST" action="../actions/register-company-action.php">
            <div class="form-group">
                <label for="nom_entreprise">Nom de l'entreprise *</label>
                <input type="text" id="nom_entreprise" name="nom_entreprise" required>
            </div>

            <div class="form-group">
                <label for="email">Email *</label>
                <input type="email" id="email" name="email" required>
            </div>

            <div class="form-group">
                <label for="telephone">Téléphone *</label>
                <input type="tel" id="telephone" name="telephone" required>
            </div>

            <div class="form-group">
                <label for="adresse">Adresse *</label>
                <input type="text" id="adresse" name="adresse" required>
            </div>

            <div class="form-group">
                <label for="password">Mot de passe *</label>
                <input type="password" id="password" name="password" minlength="6" required>
            </div>

            <div class="form-group">
                <label for="confirm_password">Confirmer mot de passe *</label>
                <input type="password" id="confirm_password" name="confirm_password" minlength="6" required>
            </div>

            <button type="submit" class="btn btn-primary">S'inscrire</button>

            <p class="bottom-text">
                Vous avez déjà un compte ?
                <a href="login.php"><span>Se connecter</span></a>
            </p>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>