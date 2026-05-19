<?php
session_start();
require_once '../includes/db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['error' => 'Non connecté', 'code' => 401]);
    exit();
}

$action = $_POST['action'] ?? '';

switch ($action) {

    case 'ajouter':
        $platId = intval($_POST['plat_id'] ?? 0);
        if ($platId <= 0) { echo json_encode(['error' => 'ID invalide']); exit(); }

        // Vérifier que le plat existe
        $stmt = $pdo->prepare("SELECT id, nom, prix, photo FROM plats WHERE id = ? AND disponible = 1");
        $stmt->execute([$platId]);
        $plat = $stmt->fetch();
        if (!$plat) { echo json_encode(['error' => 'Plat introuvable']); exit(); }

        // Ajouter au panier en session
        if (!isset($_SESSION['panier'][$platId])) {
            $_SESSION['panier'][$platId] = [
                'plat_id'  => $platId,
                'nom'      => $plat['nom'],
                'prix'     => floatval($plat['prix']),
                'photo'    => $plat['photo'],
                'quantite' => 1
            ];
        } else {
            $_SESSION['panier'][$platId]['quantite']++;
        }

        echo json_encode([
            'success'    => true,
            'nb_total'   => array_sum(array_column($_SESSION['panier'], 'quantite')),
            'quantite'   => $_SESSION['panier'][$platId]['quantite']
        ]);
        break;

    case 'retirer':
        $platId = intval($_POST['plat_id'] ?? 0);
        if (isset($_SESSION['panier'][$platId])) {
            if ($_SESSION['panier'][$platId]['quantite'] > 1) {
                $_SESSION['panier'][$platId]['quantite']--;
            } else {
                unset($_SESSION['panier'][$platId]);
            }
        }
        echo json_encode([
            'success'  => true,
            'nb_total' => array_sum(array_column($_SESSION['panier'] ?? [], 'quantite'))
        ]);
        break;

    case 'supprimer':
        $platId = intval($_POST['plat_id'] ?? 0);
        unset($_SESSION['panier'][$platId]);
        echo json_encode(['success' => true]);
        break;

    case 'vider':
        $_SESSION['panier'] = [];
        echo json_encode(['success' => true]);
        break;

    case 'lire':
        $panier = $_SESSION['panier'] ?? [];
        $total = array_reduce($panier, fn($sum, $item) => $sum + ($item['prix'] * $item['quantite']), 0);
        echo json_encode(['items' => array_values($panier), 'total' => round($total, 2)]);
        break;

    default:
        echo json_encode(['error' => 'Action inconnue']);
}
?>