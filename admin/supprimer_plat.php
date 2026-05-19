<?php
session_start();
require_once '../includes/db.php';
require_once '../includes/auth.php';
verifierAdmin();

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) {
    header('Location: plats.php');
    exit();
}

// Récupérer le nom de la photo pour la supprimer du disque
$stmt = $pdo->prepare("SELECT photo FROM plats WHERE id = ?");
$stmt->execute([$id]);
$plat = $stmt->fetch();

if ($plat) {
    // Supprimer la photo du serveur
    $photoPath = __DIR__ . '/../uploads/' . $plat['photo'];
    if (file_exists($photoPath)) {
        unlink($photoPath);
    }
    // Supprimer le plat de la BDD
    $stmt = $pdo->prepare("DELETE FROM plats WHERE id = ?");
    $stmt->execute([$id]);
}

header('Location: plats.php?success=deleted');
exit();