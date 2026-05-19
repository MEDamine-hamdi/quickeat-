<?php
session_start();
require_once '../includes/db.php';
require_once '../includes/auth.php';
verifierAdmin();

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom         = trim($_POST['nom'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $prix        = floatval($_POST['prix'] ?? 0);
    $categorie   = trim($_POST['categorie'] ?? '');
    $disponible  = isset($_POST['disponible']) ? 1 : 0;

    // Validation
    if (empty($nom))   $errors[] = "Le nom est obligatoire.";
    if ($prix <= 0)    $errors[] = "Le prix doit être supérieur à 0.";

    // Upload photo (obligatoire)
    $photoNom = '';
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === 0) {
        $photoNom = uploadPhoto($_FILES['photo']);
        if (!$photoNom) $errors[] = "Format photo invalide (jpg, png, webp autorisés).";
    } else {
        $errors[] = "La photo est obligatoire.";
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare(
            "INSERT INTO plats (nom, description, prix, categorie, photo, disponible)
             VALUES (?, ?, ?, ?, ?, ?)"
        );
        $stmt->execute([$nom, $description, $prix, $categorie, $photoNom, $disponible]);
        header('Location: plats.php?success=1');
        exit();
    }
}

function uploadPhoto(array $file): string|false {
    $allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
    $maxSize = 2 * 1024 * 1024; // 2 Mo

    if (!in_array($file['type'], $allowedTypes)) return false;
    if ($file['size'] > $maxSize) return false;

    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $newName = uniqid('plat_', true) . '.' . $ext;
    $dest = __DIR__ . '/../uploads/' . $newName;

    if (move_uploaded_file($file['tmp_name'], $dest)) {
        return $newName;
    }
    return false;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>Ajouter un plat</title></head>
<body>
  <?php include 'partials/sidebar.php'; ?>
  <main>
    <h1>Ajouter un plat</h1>

    <?php foreach ($errors as $e): ?>
      <div class="alert error"><?= htmlspecialchars($e) ?></div>
    <?php endforeach; ?>

    <!-- enctype obligatoire pour upload fichier -->
    <form method="POST" enctype="multipart/form-data" class="form-card">
      <div class="form-group">
        <label>Nom du plat *</label>
        <input type="text" name="nom" required value="<?= htmlspecialchars($_POST['nom'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label>Description</label>
        <textarea name="description" rows="3"><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label>Prix (€) *</label>
          <input type="number" name="prix" step="0.01" min="0.01" required value="<?= $_POST['prix'] ?? '' ?>">
        </div>
        <div class="form-group">
          <label>Catégorie</label>
          <select name="categorie">
            <option value="Pizza">Pizza</option>
            <option value="Burger">Burger</option>
            <option value="Salade">Salade</option>
            <option value="Dessert">Dessert</option>
            <option value="Boisson">Boisson</option>
          </select>
        </div>
      </div>
      <div class="form-group">
        <label>Photo * (jpg, png, webp — max 2Mo)</label>
        <input type="file" name="photo" accept="image/*" required id="photoInput">
        <img id="preview" style="display:none;width:120px;margin-top:8px;border-radius:8px">
      </div>
      <div class="form-group">
        <label>
          <input type="checkbox" name="disponible" checked> Disponible à la commande
        </label>
      </div>
      <button type="submit" class="btn-primary">Enregistrer le plat</button>
      <a href="plats.php" class="btn-secondary">Annuler</a>
    </form>
  </main>

  <script>
    // Prévisualisation de l'image avant upload
    document.getElementById('photoInput').addEventListener('change', function() {
      const preview = document.getElementById('preview');
      const file = this.files[0];
      if (file) {
        preview.src = URL.createObjectURL(file);
        preview.style.display = 'block';
      }
    });
  </script>
</body>
</html>