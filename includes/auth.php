<?php
// Vérifier que l'utilisateur est bien admin
function verifierAdmin() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
        header('Location: /client/login.php');
        exit();
    }
}

// Appel en haut de chaque page admin :
// require_once '../includes/auth.php';
// verifierAdmin();
?>