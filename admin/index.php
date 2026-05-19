<?php
session_start();
require_once '../includes/db.php';
require_once '../includes/auth.php';
verifierAdmin();

// --- Statistiques ---

// Nb commandes aujourd'hui
$stmtToday = $pdo->query(
    "SELECT COUNT(*) AS total FROM commandes WHERE DATE(created_at) = CURDATE()"
);
$cmdAujourdhui = $stmtToday->fetch()['total'];

// Chiffre d'affaires du mois
$stmtCA = $pdo->query(
    "SELECT COALESCE(SUM(total), 0) AS ca FROM commandes
     WHERE MONTH(created_at) = MONTH(NOW())
     AND statut != 'annulee'"
);
$caMois = $stmtCA->fetch()['ca'];

// Nb clients total
$nbClients = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'client'")->fetchColumn();

// Nb plats dispo
$nbPlats = $pdo->query("SELECT COUNT(*) FROM plats WHERE disponible = 1")->fetchColumn();

// Top 5 plats commandés
$stmtTop = $pdo->query(
    "SELECT p.nom, SUM(cp.quantite) AS total_cmd
     FROM commande_plats cp
     JOIN plats p ON p.id = cp.plat_id
     GROUP BY cp.plat_id
     ORDER BY total_cmd DESC
     LIMIT 5"
);
$topPlats = $stmtTop->fetchAll();

// Commandes des 7 derniers jours (pour graphique)
$stmtGraph = $pdo->query(
    "SELECT DATE(created_at) AS jour, COUNT(*) AS nb
     FROM commandes
     WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
     GROUP BY DATE(created_at)
     ORDER BY jour ASC"
);
$graphData = $stmtGraph->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Dashboard Admin — QuickEat</title>
  <link rel="stylesheet" href="../assets/admin.css">
</head>
<body>
  <?php include 'partials/sidebar.php'; ?>
  <main>
    <h1>Tableau de bord</h1>

    <!-- Cartes stats -->
    <div class="stats-grid">
      <div class="stat-card">
        <span class="stat-icon">📦</span>
        <div class="stat-value"><?= $cmdAujourdhui ?></div>
        <div class="stat-label">Commandes aujourd'hui</div>
      </div>
      <div class="stat-card">
        <span class="stat-icon">💰</span>
        <div class="stat-value"><?= number_format($caMois, 2) ?> €</div>
        <div class="stat-label">CA ce mois</div>
      </div>
      <div class="stat-card">
        <span class="stat-icon">👥</span>
        <div class="stat-value"><?= $nbClients ?></div>
        <div class="stat-label">Clients inscrits</div>
      </div>
      <div class="stat-card">
        <span class="stat-icon">🍕</span>
        <div class="stat-value"><?= $nbPlats ?></div>
        <div class="stat-label">Plats disponibles</div>
      </div>
    </div>

    <!-- Graphique Chart.js -->
    <div class="chart-card">
      <h2>Commandes — 7 derniers jours</h2>
      <canvas id="chartCommandes" height="100"></canvas>
    </div>

    <!-- Top plats -->
    <div class="top-card">
      <h2>Top 5 plats commandés</h2>
      <ol>
        <?php foreach ($topPlats as $p): ?>
          <li><strong><?= htmlspecialchars($p['nom']) ?></strong> — <?= $p['total_cmd'] ?> commandes</li>
        <?php endforeach; ?>
      </ol>
    </div>
  </main>

  <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.0/chart.umd.min.js"></script>
  <script>
    const labels = <?= json_encode(array_column($graphData, 'jour')) ?>;
    const data   = <?= json_encode(array_column($graphData, 'nb')) ?>;

    new Chart(document.getElementById('chartCommandes'), {
      type: 'bar',
      data: {
        labels: labels,
        datasets: [{
          label: 'Commandes',
          data: data,
          backgroundColor: '#f97316',
          borderRadius: 6
        }]
      },
      options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
      }
    });
  </script>
</body>
</html>