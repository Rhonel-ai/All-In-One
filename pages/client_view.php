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

    $pageTitle = "Détails client";
    include '../includes/header.php';
    ?>

    <div class="page-wrapper">
        <div class="page-card">
            <h2>Détails du client</h2>

            <p><strong>Nom :</strong> <?php echo htmlspecialchars($client['nom']); ?></p>
            <p><strong>Prénom :</strong> <?php echo htmlspecialchars($client['prenom']); ?></p>
            <p><strong>Email :</strong> <?php echo htmlspecialchars($client['email']); ?></p>
            <p><strong>Téléphone :</strong> <?php echo htmlspecialchars($client['telephone']); ?></p>
            <p><strong>Date d'inscription :</strong> <?php echo date('d/m/Y', strtotime($client['date_inscription'])); ?></p>

            <div style="margin-top:25px; text-align:center;">
                <a href="dashboard.php" class="btn btn-view">← Retour</a>
            </div>
        </div>
    </div>


<?php include '../includes/footer.php'; ?>
