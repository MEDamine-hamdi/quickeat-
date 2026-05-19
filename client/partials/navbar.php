<?php if (session_status() === PHP_SESSION_NONE) session_start(); ?>
<nav class="navbar">
  <a href="menu.php" class="navbar-logo">🍕 QuickEat</a>
  <div class="navbar-links">
    <a href="menu.php">Menu</a>
    <a href="profil.php">Mon profil</a>
    <a href="panier.php" class="btn-cart">
      🛒 Panier
      <span class="cart-count">
        <?= array_sum(array_column($_SESSION['panier'] ?? [], 'quantite')) ?>
      </span>
    </a>
    <a href="logout.php" style="color:#ef4444">Déconnexion</a>
  </div>
</nav>