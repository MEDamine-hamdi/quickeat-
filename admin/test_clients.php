<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
require_once '../includes/db.php';

$clients = $pdo->query("SELECT * FROM users WHERE role = 'client'")->fetchAll();
echo "<pre>";
print_r($clients);
echo "</pre>";