<?php
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit(); }

$panier = $_SESSION['panier'] ?? [];
if (empty($panier)) { header('Location: menu.php'); exit(); }

$total = array_reduce($panier, fn($s, $i) => $s + ($i['prix'] * $i['quantite']), 0);
$fraisLivraison = 2.99;
$totalFinal = $total + $fraisLivraison;

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $adresse = trim($_POST['adresse'] ?? '');
    if (empty($adresse)) $errors[] = "L'adresse de livraison est obligatoire.";

    if (empty($errors)) {
        // Démarrer une transaction pour insérer commande + lignes
        $pdo->beginTransaction();
        try {
            // 1. Insérer la commande
            $stmt = $pdo->prepare(
                "INSERT INTO commandes (user_id, total, statut, adresse_livraison)
                 VALUES (?, ?, 'en_attente', ?)"
            );
            $stmt->execute([$_SESSION['user_id'], $totalFinal, $adresse]);
            $commandeId = $pdo->lastInsertId();

            // 2. Insérer les lignes de commande
            $stmtLigne = $pdo->prepare(
                "INSERT INTO commande_plats (commande_id, plat_id, quantite, prix_unitaire)
                 VALUES (?, ?, ?, ?)"
            );
            foreach ($panier as $item) {
                $stmtLigne->execute([
                    $commandeId,
                    $item['plat_id'],
                    $item['quantite'],
                    $item['prix']
                ]);
            }

            // 3. Valider la transaction
            $pdo->commit();

            // 4. Vider le panier
            $_SESSION['panier'] = [];

            // 5. Rediriger vers confirmation
            header("Location: confirmation.php?id=$commandeId");
            exit();

        } catch (Exception $e) {
            $pdo->rollBack();
            $errors[] = "Erreur lors de la commande. Veuillez réessayer.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>Commande — QuickEat</title><link rel="stylesheet" href="../assets/client.css"></head>
<body>
  <?php include 'partials/navbar.php'; ?>
  <main class="container">
    <h1>Confirmer la commande</h1>

    <?php foreach ($errors as $e): ?><div class="alert error"><?= htmlspecialchars($e) ?></div><?php endforeach; ?>

    <div class="checkout-layout">
      <form method="POST" class="checkout-form">
        <h2>Adresse de livraison</h2>
        <div class="form-group">
          <label>Adresse complète *</label>
          <textarea name="adresse" rows="3" placeholder="10 rue des Lilas, 75001 Paris" required></textarea>
        </div>
        <button type="submit" class="btn-primary full">
          ✅ Valider la commande — <?= number_format($totalFinal, 2) ?> €
        </button>
      </form>

      <div class="checkout-recap">
        <h2>Récapitulatif</h2>
        <?php foreach ($panier as $item): ?>
          <div class="recap-line">
            <span><?= htmlspecialchars($item['nom']) ?> × <?= $item['quantite'] ?></span>
            <span><?= number_format($item['prix'] * $item['quantite'], 2) ?> €</span>
          </div>
        <?php endforeach; ?>
        <div class="recap-separator"></div>
        <div class="recap-line"><span>Sous-total</span><span><?= number_format($total, 2) ?> €</span></div>
        <div class="recap-line"><span>Livraison</span><span>2.99 €</span></div>
        <div class="recap-total"><span>Total</span><span><?= number_format($totalFinal, 2) ?> €</span></div>
      </div>
    </div>
  </main>
</body>
</html>