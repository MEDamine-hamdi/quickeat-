<?php
session_start();
require_once '../includes/db.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom      = trim($_POST['nom'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm'] ?? '';

    // Validations
    if (empty($nom))             $errors[] = "Le nom est obligatoire.";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Email invalide.";
    if (strlen($password) < 6)   $errors[] = "Mot de passe trop court (6 caractères min).";
    if ($password !== $confirm)  $errors[] = "Les mots de passe ne correspondent pas.";

    // Vérifier si l'email existe déjà
    if (empty($errors)) {
        $check = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $check->execute([$email]);
        if ($check->fetch()) {
            $errors[] = "Cet email est déjà utilisé.";
        }
    }

    if (empty($errors)) {
        // Hasher le mot de passe (JAMAIS stocker en clair !)
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare(
            "INSERT INTO users (nom, email, password, role) VALUES (?, ?, ?, 'client')"
        );
        $stmt->execute([$nom, $email, $hash]);

        // Connecter automatiquement après inscription
        $_SESSION['user_id'] = $pdo->lastInsertId();
        $_SESSION['nom']     = $nom;
        $_SESSION['role']    = 'client';

        header('Location: menu.php');
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Inscription — QuickEat</title>
  <link rel="stylesheet" href="../assets/client.css">
</head>
<body>
  <div class="auth-container">
    <div class="auth-card">
      <div class="auth-logo">🍕 QuickEat</div>
      <h1>Créer un compte</h1>

      <?php foreach ($errors as $e): ?>
        <div class="alert error"><?= htmlspecialchars($e) ?></div>
      <?php endforeach; ?>

      <form method="POST">
        <div class="form-group">
          <label>Nom complet</label>
          <input type="text" name="nom" placeholder="Ton nom" required
                 value="<?= htmlspecialchars($_POST['nom'] ?? '') ?>">
        </div>
        <div class="form-group">
          <label>Email</label>
          <input type="email" name="email" placeholder="email@exemple.com" required
                 value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
        </div>
        <div class="form-group">
          <label>Mot de passe</label>
          <input type="password" name="password" placeholder="6 caractères minimum" required>
        </div>
        <div class="form-group">
          <label>Confirmer le mot de passe</label>
          <input type="password" name="confirm" placeholder="Répète le mot de passe" required>
        </div>
        <button type="submit" class="btn-primary full">S'inscrire</button>
      </form>
      <p class="auth-link">Déjà un compte ? <a href="login.php">Se connecter</a></p>
    </div>
  </div>
</body>
</html>