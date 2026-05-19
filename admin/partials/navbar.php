<?php if (session_status() === PHP_SESSION_NONE) session_start(); ?>
<div class="sidebar">
  <div class="sidebar-logo">🍕 QuickEat Admin</div>
  <nav>
    <a href="index.php">📊 Dashboard</a>
    <a href="plats.php">🍕 Plats</a>
    <a href="commandes.php">📦 Commandes</a>
    <a href="clients.php">👥 Clients</a>
    <a href="../client/logout.php" style="color:#ef4444">🚪 Déconnexion</a>
  </nav>
</div>