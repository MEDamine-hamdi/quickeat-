<?php
session_start();
require_once '../includes/db.php';
require_once '../includes/auth.php';
verifierAdmin();

$id     = intval($_POST['id'] ?? 0);
$statut = $_POST['statut'] ?? '';
$allowed = ['en_attente', 'en_cours', 'livree', 'annulee'];

if ($id > 0 && in_array($statut, $allowed)) {
    $stmt = $pdo->prepare("UPDATE commandes SET statut = ? WHERE id = ?");
    $stmt->execute([$statut, $id]);
}

header('Location: commandes.php');
exit();