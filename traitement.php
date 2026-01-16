<?php
require_once 'connexion.php';

if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    
    if ($_GET['action'] === 'upd_status' && isset($_GET['new_status'])) {
        $status = $_GET['new_status'];
        $allowed = ['todo', 'progress', 'done'];
        
        if (in_array($status, $allowed)) {
            $stmt = $pdo->prepare("UPDATE taches SET statut = ? WHERE id = ?");
            $stmt->execute([$status, $id]);
        }
    }
    
    if ($_GET['action'] === 'delete') {
        $stmt = $pdo->prepare("DELETE FROM taches WHERE id = ?");
        $stmt->execute([$id]);
    }
}

header('Location: index.php');
exit;