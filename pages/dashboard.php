<?php
require_once '../config/database.php';
startSecureSession();

// Vérifier si l'utilisateur est connecté
if (!isLoggedIn()) {
    redirect('login.php');
}

// Pagination
$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Recherche
$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';
$searchCondition = '';
$searchParams = [];

if (strlen($search) >= 3) {
    // CORRECTION : Utilisation de marqueurs uniques pour éviter l'erreur SQLSTATE[HY093]
    $searchCondition = " WHERE nom LIKE :s1 OR prenom LIKE :s2 OR email LIKE :s3";
    $searchParams = [
        ':s1' => "%$search%",
        ':s2' => "%$search%",
        ':s3' => "%$search%"
    ];
}



// Compter les clients
$stmtCountClients = $pdo->prepare("SELECT COUNT(*) as total FROM clients" . $searchCondition);
$stmtCountClients->execute($searchParams);
$totalClients = $stmtCountClients->fetch()['total'];

// Compter les entreprises
$stmtCountCompanies = $pdo->query("SELECT COUNT(*) as total FROM entreprises");
$totalCompanies = $stmtCountCompanies->fetch()['total'];

// Récupérer les clients avec pagination
$stmtClients = $pdo->prepare("SELECT * FROM clients" . $searchCondition . " ORDER BY date_inscription DESC LIMIT :limit OFFSET :offset");
foreach ($searchParams as $key => $value) {
    $stmtClients->bindValue($key, $value);
}
$stmtClients->bindValue(':limit', $limit, PDO::PARAM_INT);
$stmtClients->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmtClients->execute();
$clients = $stmtClients->fetchAll();

// Calculer le nombre total de pages
$totalPages = ceil($totalClients / $limit);

$pageTitle = 'Tableau de bord - All in One';
include '../includes/header.php';
?>

<div class="dashboard-container">
    <header class="dashboard-header">
        <div class="header-content">
            <div class="logo-section">
                <img src="<?php echo URL_ROOT; ?>/assets/images/logo.png" alt="Logo" style="height: 60px; width: auto; margin-bottom: 10px;">
                <p class="subtitle">All in One</p>
                
            </div>
            
            <div class="user-section">
                <span>Bienvenue, <?php echo sanitize($_SESSION['user_name'] ?? 'Utilisateur'); ?></span>
                <a href="../actions/logout.php" class="btn btn-logout">Déconnexion</a>
            </div>
        </div>
    </header>

    <main class="dashboard-main">
        <div class="stats-container">
            <div class="stat-card">
                <div class="stat-icon">👥</div>
                <div class="stat-info">
                    <h3><?php echo $totalClients; ?></h3>
                    <p>Clients</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">🏢</div>
                <div class="stat-info">
                    <h3><?php echo $totalCompanies; ?></h3>
                    <p>Entreprises</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">📊</div>
                <div class="stat-info">
                    <h3><?php echo $totalClients + $totalCompanies; ?></h3>
                    <p>Total Inscrits</p>
                </div>
            </div>
        </div>

        <div class="search-section">
            <h2>Liste des clients</h2>
            <form method="GET" class="search-form" id="searchForm">
                <input 
                    type="text" 
                    name="search" 
                    id="searchInput" 
                    placeholder="Rechercher un client (min 3 caractères)..." 
                    value="<?php echo htmlspecialchars($search); ?>"
                >
                <button type="submit" class="btn btn-search">🔍 Rechercher</button>
            </form>
        </div>

        <div class="table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nom</th>
                        <th>Prénom</th>
                        <th>Email</th>
                        <th>Téléphone</th>
                        <th>Date d'inscription</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($clients) > 0): ?>
                        <?php foreach ($clients as $client): ?>
                            <tr>
                                <td><?php echo $client['id']; ?></td>
                                <td><?php echo htmlspecialchars($client['nom']); ?></td>
                                <td><?php echo htmlspecialchars($client['prenom']); ?></td>
                                <td><?php echo htmlspecialchars($client['email']); ?></td>
                                <td><?php echo htmlspecialchars($client['telephone']); ?></td>
                                <td><?php echo date('d/m/Y', strtotime($client['date_inscription'])); ?></td>
                                
                                <td class="actions">
                                    <a href="client_view.php?id=<?php echo $client['id']; ?>" class="btn btn-view">
                                        👁 Voir
                                    </a>

                                    <a href="client_edit.php?id=<?php echo $client['id']; ?>" class="btn btn-edit">
                                        ✏️ Modifier
                                    </a>

                                    <button class="btn btn-delete"
                                        onclick="deleteClient(<?php echo $client['id']; ?>, '<?php echo htmlspecialchars($client['nom'] . ' ' . $client['prenom']); ?>')">
                                        🗑️ Supprimer
                                    </button>
                                </td>

                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="no-data">Aucun client trouvé</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php if ($totalPages > 1): ?>
            <div class="pagination">
                <?php if ($page > 1): ?>
                    <a href="?page=<?php echo $page - 1; ?><?php echo $search ? '&search=' . urlencode($search) : ''; ?>" class="page-link">← Précédent</a>
                <?php endif; ?>

                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <a href="?page=<?php echo $i; ?><?php echo $search ? '&search=' . urlencode($search) : ''; ?>" 
                       class="page-link <?php echo $i == $page ? 'active' : ''; ?>">
                        <?php echo $i; ?>
                    </a>
                <?php endfor; ?>

                <?php if ($page < $totalPages): ?>
                    <a href="?page=<?php echo $page + 1; ?><?php echo $search ? '&search=' . urlencode($search) : ''; ?>" class="page-link">Suivant →</a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </main>
</div>

<?php include '../includes/footer.php'; ?>