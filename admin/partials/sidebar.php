<?php if (session_status() === PHP_SESSION_NONE) session_start(); ?>
<div class="sidebar">
  <div class="sidebar-logo">🍕 QuickEat Admin</div>
  <nav>
    <a href="index.php" <?= basename($_SERVER['PHP_SELF']) == 'index.php' ? 'class="active"' : '' ?>>
      📊 Dashboard
    </a>
    <a href="plats.php" <?= basename($_SERVER['PHP_SELF']) == 'plats.php' ? 'class="active"' : '' ?>>
      🍕 Plats
    </a>
    <a href="commandes.php" <?= basename($_SERVER['PHP_SELF']) == 'commandes.php' ? 'class="active"' : '' ?>>
      📦 Commandes
    </a>
    <a href="clients.php" <?= basename($_SERVER['PHP_SELF']) == 'clients.php' ? 'class="active"' : '' ?>>
      👥 Clients
    </a>
    <a href="../client/logout.php" style="color:#ef4444;margin-top:auto">
      🚪 Déconnexion
    </a>
  </nav>
</div>