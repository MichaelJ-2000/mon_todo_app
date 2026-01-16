<?php
require_once 'connexion.php';
$erreurs = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre = trim($_POST['titre'] ?? '');
    $desc = trim($_POST['description'] ?? '');
    $priorite = (int)($_POST['priorite'] ?? 0);
    $echeance = $_POST['date_echeance'] ?? null;

    if (empty($titre)) $erreurs[] = "Le titre est obligatoire.";

    if (empty($erreurs)) {
        $stmt = $pdo->prepare("INSERT INTO taches (titre, description, priorite, date_echeance) VALUES (?, ?, ?, ?)");
        $stmt->execute([$titre, $desc, $priorite, $echeance]);
        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Ajouter une tâche</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="form-container">
        <h2>Nouvelle Tâche</h2>
        <?php foreach($erreurs as $e): ?> <p style="color:red"><?= $e ?></p> <?php endforeach; ?>
        
        <form method="POST">
            <input type="text" name="titre" placeholder="Titre (obligatoire)" required>
            <textarea name="description" placeholder="Description"></textarea>
            <label>Priorité (0 à 5) :</label>
            <input type="number" name="priorite" min="0" max="5" value="0">
            <label>Date d'échéance :</label>
            <input type="date" name="date_echeance">
            <button type="submit">Enregistrer</button>
            <a href="index.php">Retour</a>
        </form>
    </div>
</body>
</html>