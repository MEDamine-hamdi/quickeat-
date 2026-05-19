<?php
session_start();
require_once '../includes/db.php';

// Rediriger si non connecté
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Récupérer les plats disponibles, filtrés par catégorie si besoin
$categorie = $_GET['cat'] ?? '';
$params = [1]; // disponible = 1
$where = "WHERE disponible = ?";

if (!empty($categorie)) {
    $where .= " AND categorie = ?";
    $params[] = $categorie;
}

$stmt = $pdo->prepare("SELECT * FROM plats $where ORDER BY categorie, nom");
$stmt->execute($params);
$plats = $stmt->fetchAll();

// Récupérer les catégories distinctes
$categories = $pdo->query("SELECT DISTINCT categorie FROM plats WHERE disponible = 1 ORDER BY categorie")
                   ->fetchAll(PDO::FETCH_COLUMN);

// Nb articles dans le panier (depuis la session)
$nbPanier = array_sum(array_column($_SESSION['panier'] ?? [], 'quantite'));
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Menu — QuickEat</title>
  <link rel="stylesheet" href="../assets/client.css">
</head>
<body>
  <?php include 'partials/navbar.php'; ?>
  <main class="container">
    <div class="menu-header">
      <h1>Notre menu 🍕</h1>
      <a href="panier.php" class="btn-cart">🛒 Panier <span class="cart-count"><?= $nbPanier ?></span></a>
    </div>

    <!-- Filtres catégories -->
    <div class="cat-filter">
      <a href="menu.php" class="cat-btn <?= !$categorie ? 'active' : '' ?>">Tout</a>
      <?php foreach ($categories as $cat): ?>
        <a href="?cat=<?= urlencode($cat) ?>" class="cat-btn <?= $categorie === $cat ? 'active' : '' ?>">
          <?= htmlspecialchars($cat) ?>
        </a>
      <?php endforeach; ?>
    </div>

    <!-- Grille des plats -->
    <div class="plats-grid">
      <?php foreach ($plats as $plat): ?>
        <div class="plat-card" data-id="<?= $plat['id'] ?>" data-prix="<?= $plat['prix'] ?>">
          <img src="../uploads/<?= htmlspecialchars($plat['photo']) ?>"
               alt="<?= htmlspecialchars($plat['nom']) ?>"
               onerror="this.src='../assets/no-image.png'">
          <div class="plat-info">
            <span class="plat-cat"><?= htmlspecialchars($plat['categorie']) ?></span>
            <h3><?= htmlspecialchars($plat['nom']) ?></h3>
            <p><?= htmlspecialchars($plat['description']) ?></p>
            <div class="plat-footer">
              <strong class="plat-prix"><?= number_format($plat['prix'], 2) ?> €</strong>
              <button class="btn-add-cart" onclick="ajouterAuPanier(<?= $plat['id'] ?>, this)">
                + Ajouter
              </button>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </main>

  <script src="../assets/panier.js"></script>
</body>
</html>