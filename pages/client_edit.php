<?php
    require_once '../config/database.php';
    startSecureSession();

    if (!isLoggedIn()) {
        redirect('login.php');
    }

    $id = (int)($_GET['id'] ?? 0);

    $stmt = $pdo->prepare("SELECT * FROM clients WHERE id = ?");
    $stmt->execute([$id]);
    $client = $stmt->fetch();

    if (!$client) {
        redirect('dashboard.php');
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $nom = sanitize($_POST['nom']);
        $prenom = sanitize($_POST['prenom']);
        $email = sanitize($_POST['email']);
        $telephone = sanitize($_POST['telephone']);

        $update = $pdo->prepare("
            UPDATE clients 
            SET nom = ?, prenom = ?, email = ?, telephone = ?
            WHERE id = ?
        ");
        $update->execute([$nom, $prenom, $email, $telephone, $id]);

        redirect('dashboard.php');
    }

    $pageTitle = "Modifier client";
    include '../includes/header.php';
    ?>

    <div class="page-wrapper">
        <div class="page-card">
            <h2>Modifier le client</h2>

            <form method="POST" class="edit-form">

                <label>Nom :</label>
                <input type="text" name="nom" value="<?php echo htmlspecialchars($client['nom']); ?>" required>

                <label>Prénom :</label>
                <input type="text" name="prenom" value="<?php echo htmlspecialchars($client['prenom']); ?>" required>

                <label>Email :</label>
                <input type="email" name="email" value="<?php echo htmlspecialchars($client['email']); ?>" required>

                <label>Téléphone :</label>
                <input type="text" name="telephone" value="<?php echo htmlspecialchars($client['telephone']); ?>" required>

                <div style="margin-top:25px; display:flex; gap:10px; justify-content:center;">
                    <button type="submit" class="btn btn-edit">💾 Enregistrer</button>
                    <a href="dashboard.php" class="btn btn-view">Annuler</a>
                </div>

            </form>
        </div>
    </div>


<?php include '../includes/footer.php'; ?>
