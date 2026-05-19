<?php
session_start();
require_once '../includes/db.php';

// Rediriger si non connecté
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$userId = $_SESSION['user_id'];
$success = '';
$errors = [];

// Récupérer les données utilisateur
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$userId]);
$user = $stmt->fetch();

// Modifier le profil
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profil'])) {
    $nom   = trim($_POST['nom'] ?? '');
    $email = trim($_POST['email'] ?? '');

    if (empty($nom))  $errors[] = "Le nom est obligatoire.";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Email invalide.";

    // Vérifier que l'email n'est pas déjà pris par quelqu'un d'autre
    $check = $pdo->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
    $check->execute([$email, $userId]);
    if ($check->fetch()) $errors[] = "Cet email est déjà utilisé.";

    if (empty($errors)) {
        $pdo->prepare("UPDATE users SET nom = ?, email = ? WHERE id = ?")
            ->execute([$nom, $email, $userId]);
        $_SESSION['nom'] = $nom;
        $success = "Profil mis à jour !";
        $user['nom']   = $nom;
        $user['email'] = $email;
    }
}

// Changer le mot de passe
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_password'])) {
    $ancien  = $_POST['ancien_password'] ?? '';
    $nouveau = $_POST['nouveau_password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if (!password_verify($ancien, $user['password'])) {
        $errors[] = "Ancien mot de passe incorrect.";
    } elseif (strlen($nouveau) < 6) {
        $errors[] = "Nouveau mot de passe trop court.";
    } elseif ($nouveau !== $confirm) {
        $errors[] = "Les mots de passe ne correspondent pas.";
    } else {
        $hash = password_hash($nouveau, PASSWORD_DEFAULT);
        $pdo->prepare("UPDATE users SET password = ? WHERE id = ?")->execute([$hash, $userId]);
        $success = "Mot de passe modifié !";
    }
}

// Récupérer l'historique des commandes
$stmtCmds = $pdo->prepare(
    "SELECT c.*, COUNT(cp.id) AS nb_plats
     FROM commandes c
     LEFT JOIN commande_plats cp ON cp.commande_id = c.id
     WHERE c.user_id = ?
     GROUP BY c.id
     ORDER BY c.created_at DESC"
);
$stmtCmds->execute([$userId]);
$commandes = $stmtCmds->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>Mon profil</title><link rel="stylesheet" href="../assets/client.css"></head>
<body>
  <?php include 'partials/navbar.php'; ?>
  <main class="container">
    <h1>Mon profil</h1>

    <?php if ($success): ?><div class="alert success"><?= $success ?></div><?php endif; ?>
    <?php foreach ($errors as $e): ?><div class="alert error"><?= htmlspecialchars($e) ?></div><?php endforeach; ?>

    <div class="profile-grid">
      <!-- Modifier profil -->
      <div class="card">
        <h2>Mes informations</h2>
        <form method="POST">
          <div class="form-group">
            <label>Nom</label>
            <input type="text" name="nom" value="<?= htmlspecialchars($user['nom']) ?>" required>
          </div>
          <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>
          </div>
          <button type="submit" name="update_profil" class="btn-primary">Enregistrer</button>
        </form>
      </div>

      <!-- Changer MDP -->
      <div class="card">
        <h2>Changer le mot de passe</h2>
        <form method="POST">
          <div class="form-group">
            <label>Ancien mot de passe</label>
            <input type="password" name="ancien_password" required>
          </div>
          <div class="form-group">
            <label>Nouveau mot de passe</label>
            <input type="password" name="nouveau_password" required>
          </div>
          <div class="form-group">
            <label>Confirmer</label>
            <input type="password" name="confirm_password" required>
          </div>
          <button type="submit" name="change_password" class="btn-secondary">Modifier</button>
        </form>
      </div>
    </div>

    <!-- Historique commandes -->
    <div class="card" style="margin-top:2rem">
      <h2>Mes commandes</h2>
      <?php if (empty($commandes)): ?>
        <p style="color:#888">Aucune commande pour l'instant.</p>
      <?php else: ?>
        <table class="data-table">
          <thead><tr><th>#</th><th>Date</th><th>Plats</th><th>Total</th><th>Statut</th></tr></thead>
          <tbody>
          <?php foreach ($commandes as $cmd): ?>
            <tr>
              <td>#<?= $cmd['id'] ?></td>
              <td><?= date('d/m/Y', strtotime($cmd['created_at'])) ?></td>
              <td><?= $cmd['nb_plats'] ?> article(s)</td>
              <td><?= number_format($cmd['total'], 2) ?> €</td>
              <td><span class="badge badge-<?= $cmd['statut'] ?>"><?= $cmd['statut'] ?></span></td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      <?php endif; ?>
    </div>
  </main>
</body>
</html>