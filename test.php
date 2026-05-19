<?php
try {
    $pdo = new PDO('mysql:host=localhost;port=3307;dbname=quickeat', 'root', '');
    echo "✅ Connexion réussie !";
} catch (PDOException $e) {
    echo "❌ Erreur : " . $e->getMessage();
}