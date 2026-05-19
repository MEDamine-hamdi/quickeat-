<?php
session_start();
require_once '../includes/db.php';
require_once '../includes/auth.php';
verifierAdmin();

// Récupérer tous les plats
$stmt = $pdo->query("SELECT * FROM plats ORDER BY created_at DESC");
$plats = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Gestion des plats — Admin</title>
  <link rel="stylesheet" href="../assets/admin.css">
</head>
<body>
  <?php include 'partials/sidebar.php'; ?>
  <main>
    <div class="page-header">
      <h1>Plats</h1>
      <a href="ajouter_plat.php" class="btn-primary">+ Ajouter un plat</a>
    </div>

    <?php if (isset($_GET['success'])): ?>
      <div class="alert success">Plat enregistré avec succès !</div>
    <?php endif; ?>

    <table class="data-table">
      <thead>
        <tr>
          <th>Photo</th><th>Nom</th><th>Catégorie</th>
          <th>Prix</th><th>Dispo</th><th>Actions</th>
        </tr>
      </thead>
      <tbody>
      <?php foreach ($plats as $plat): ?>
        <tr>
          <td>
            <img src="../uploads/<?= htmlspecialchars($plat['photo']) ?>"
                 alt="" style="width:50px;height:50px;object-fit:cover;border-radius:6px">
          </td>
          <td><?= htmlspecialchars($plat['nom']) ?></td>
          <td><?= htmlspecialchars($plat['categorie']) ?></td>
          <td><strong><?= number_format($plat['prix'], 2) ?> €</strong></td>
          <td>
            <span class="badge <?= $plat['disponible'] ? 'green' : 'red' ?>">
              <?= $plat['disponible'] ? 'Oui' : 'Non' ?>
            </span>
          </td>
          <td>
            <a href="modifier_plat.php?id=<?= $plat['id'] ?>" class="btn-edit">Modifier</a>
            <a href="supprimer_plat.php?id=<?= $plat['id'] ?>"
               onclick="return confirm('Supprimer ce plat ?')" class="btn-delete">Supprimer</a>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </main>
</body>
</html>