<?php
header('Content-Type: application/json');
require_once 'connexion.php';

$query = "SELECT * FROM taches WHERE 1=1";
$params = [];

if (!empty($_GET['statut'])) {
    $query .= " AND statut = ?";
    $params[] = $_GET['statut'];
}

if (isset($_GET['priorite']) && $_GET['priorite'] === 'haute') {
    $query .= " AND priorite >= 4";
}

$stmt = $pdo->prepare($query);
$stmt->execute($params);
echo json_encode($stmt->fetchAll());