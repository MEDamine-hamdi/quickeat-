<?php
session_start();
require_once '../includes/db.php';
require_once '../includes/auth.php';
verifierAdmin();

// Filtrer par statut si demandé
$statut = $_GET['statut'] ?? '';
$params = [];
$where  = '';
if (in_array($statut, ['en_attente', 'en_cours', 'livree', 'annulee'])) {
    $where = " WHERE c.statut = ?";
    $params[] = $statut;
}

$sql = "SELECT c.*, u.nom AS client_nom, u.email AS client_email
        FROM commandes c
        JOIN users u ON u.id = c.user_id
        $where
        ORDER BY c.created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$commandes = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<link rel="stylesheet" href="../assets/admin.css">  
<meta charset="UTF-8"><title>Commandes — Admin</title></head>
<body>
  <?php include 'partials/sidebar.php'; ?>
  <main>
    <h1>Commandes</h1>

    <!-- Filtres -->
    <div class="filter-bar">
      <a href="commandes.php" class="filter-btn <?= !$statut ? 'active' : '' ?>">Toutes</a>
      <a href="?statut=en_attente" class="filter-btn <?= $statut==='en_attente' ? 'active' : '' ?>">⏳ En attente</a>
      <a href="?statut=en_cours"   class="filter-btn <?= $statut==='en_cours' ? 'active' : '' ?>">🚴 En cours</a>
      <a href="?statut=livree"     class="filter-btn <?= $statut==='livree' ? 'active' : '' ?>">✅ Livrée</a>
      <a href="?statut=annulee"    class="filter-btn <?= $statut==='annulee' ? 'active' : '' ?>">❌ Annulée</a>
    </div>

    <table class="data-table">
      <thead>
        <tr><th>#</th><th>Client</th><th>Total</th><th>Date</th><th>Statut</th><th>Action</th></tr>
      </thead>
      <tbody>
      <?php foreach ($commandes as $cmd): ?>
        <tr>
          <td>#<?= $cmd['id'] ?></td>
          <td>
            <strong><?= htmlspecialchars($cmd['client_nom']) ?></strong><br>
            <small><?= htmlspecialchars($cmd['client_email']) ?></small>
          </td>
          <td><?= number_format($cmd['total'], 2) ?> €</td>
          <td><?= date('d/m/Y H:i', strtotime($cmd['created_at'])) ?></td>
          <td><span class="badge badge-<?= $cmd['statut'] ?>"><?= $cmd['statut'] ?></span></td>
          <td>
            <form method="POST" action="changer_statut.php">
              <input type="hidden" name="id" value="<?= $cmd['id'] ?>">
              <select name="statut" onchange="this.form.submit()">
                <option value="en_attente" <?= $cmd['statut']==='en_attente'?'selected':''?>>En attente</option>
                <option value="en_cours"   <?= $cmd['statut']==='en_cours'?'selected':''?>>En cours</option>
                <option value="livree"     <?= $cmd['statut']==='livree'?'selected':''?>>Livrée</option>
                <option value="annulee"    <?= $cmd['statut']==='annulee'?'selected':''?>>Annulée</option>
              </select>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </main>
</body>
</html>