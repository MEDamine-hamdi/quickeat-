<?php
session_start();
require_once '../includes/db.php';
require_once '../includes/auth.php';
verifierAdmin();

// Récupérer tous les clients
$clients = $pdo->query(
    "SELECT u.*, COUNT(c.id) AS nb_commandes
     FROM users u
     LEFT JOIN commandes c ON c.user_id = u.id
     WHERE u.role = 'client'
     GROUP BY u.id
     ORDER BY u.created_at DESC"
)->fetchAll();

// Activer / désactiver un client
if (isset($_GET['toggle'])) {
    $id = intval($_GET['toggle']);
    $pdo->prepare("UPDATE users SET actif = NOT actif WHERE id = ?")->execute([$id]);
    header('Location: clients.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Clients — Admin</title>
  <link rel="stylesheet" href="../assets/admin.css">
</head>
<body>
  <?php include 'partials/sidebar.php'; ?>
  <main>
    <div class="page-header">
      <h1>Clients</h1>
      <span><?= count($clients) ?> client(s) inscrit(s)</span>
    </div>

    <table class="data-table">
      <thead>
        <tr>
          <th>#</th><th>Nom</th><th>Email</th>
          <th>Commandes</th><th>Inscrit le</th><th>Statut</th><th>Action</th>
        </tr>
      </thead>
      <tbody>
      <?php foreach ($clients as $client): ?>
        <tr>
          <td><?= $client['id'] ?></td>
          <td><?= htmlspecialchars($client['nom']) ?></td>
          <td><?= htmlspecialchars($client['email']) ?></td>
          <td><?= $client['nb_commandes'] ?></td>
          <td><?= date('d/m/Y', strtotime($client['created_at'])) ?></td>
          <td>
            <span class="badge <?= $client['actif'] ? 'badge-livree' : 'badge-annulee' ?>">
              <?= $client['actif'] ? 'Actif' : 'Inactif' ?>
            </span>
          </td>
          <td>
            <a href="?toggle=<?= $client['id'] ?>" class="<?= $client['actif'] ? 'btn-delete' : 'btn-edit' ?>">
              <?= $client['actif'] ? 'Désactiver' : 'Activer' ?>
            </a>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </main>
</body>
</html>