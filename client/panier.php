<?php
session_start();
if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit(); }

$panier = $_SESSION['panier'] ?? [];
$total  = array_reduce($panier, fn($s, $i) => $s + ($i['prix'] * $i['quantite']), 0);
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>Panier — QuickEat</title><link rel="stylesheet" href="../assets/client.css"></head>
<body>
  <?php include 'partials/navbar.php'; ?>
  <main class="container">
    <h1>Mon panier 🛒</h1>

    <?php if (empty($panier)): ?>
      <div class="empty-cart">
        <p>Ton panier est vide.</p>
        <a href="menu.php" class="btn-primary">Voir le menu</a>
      </div>
    <?php else: ?>
      <div class="cart-layout">
        <div class="cart-items">
          <?php foreach ($panier as $item): ?>
            <div class="cart-item">
              <img src="../uploads/<?= htmlspecialchars($item['photo']) ?>" alt="">
              <div class="cart-item-info">
                <strong><?= htmlspecialchars($item['nom']) ?></strong>
                <span><?= number_format($item['prix'], 2) ?> €</span>
              </div>
              <div class="qty-ctrl">
                <button onclick="changerQuantite(<?= $item['plat_id'] ?>, -1)">−</button>
                <span><?= $item['quantite'] ?></span>
                <button onclick="changerQuantite(<?= $item['plat_id'] ?>, 1)">+</button>
              </div>
              <strong><?= number_format($item['prix'] * $item['quantite'], 2) ?> €</strong>
              <button class="btn-del" onclick="supprimerDuPanier(<?= $item['plat_id'] ?>)">🗑</button>
            </div>
          <?php endforeach; ?>
          <button onclick="viderPanier()" class="btn-secondary">Vider le panier</button>
        </div>
        <div class="cart-summary">
          <h2>Récapitulatif</h2>
          <div class="summary-line"><span>Sous-total</span><span><?= number_format($total, 2) ?> €</span></div>
          <div class="summary-line"><span>Livraison</span><span>2.99 €</span></div>
          <div class="summary-total"><span>Total</span><span><?= number_format($total + 2.99, 2) ?> €</span></div>
          <a href="commande.php" class="btn-primary full">Commander maintenant</a>
        </div>
      </div>
    <?php endif; ?>
  </main>
  <script src="../assets/panier.js"></script>
</body>
</html>