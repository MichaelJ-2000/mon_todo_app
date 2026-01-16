<?php 
require_once 'connexion.php';
$stmt = $pdo->query("SELECT * FROM taches ORDER BY priorite DESC, date_echeance ASC");
$taches = $stmt->fetchAll();

function getPriorityClass($p) {
    return $p >= 4 ? 'priority-high' : ($p >= 2 ? 'priority-mid' : 'priority-low');
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mon Todo Pro</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Ma Gestion de Tâches</h1>
    <a href="ajouter.php" class="btn-add">+ Ajouter une tâche</a>

    <div class="kanban">
        <?php 
        $colonnes = ['todo' => 'À Faire', 'progress' => 'En Cours', 'done' => 'Terminé'];
        foreach ($colonnes as $code => $nom): 
        ?>
            <div class="column">
                <h2><?= $nom ?></h2>
                <?php foreach ($taches as $t): if ($t['statut'] === $code): ?>
                    <div class="card <?= getPriorityClass($t['priorite']) ?>">
                        <h3><?= htmlspecialchars($t['titre']) ?></h3>
                        <p><?= nl2br(htmlspecialchars($t['description'])) ?></p>
                        <small>Échéance : <?= $t['date_echeance'] ?></small>
                        
                        <div class="actions">
                            <?php if ($code !== 'todo'): ?>
                                <a href="traitement.php?action=upd_status&id=<?= $t['id'] ?>&new_status=todo">⬅️</a>
                            <?php endif; ?>
                            
                            <?php if ($code !== 'done'): ?>
                                <a href="traitement.php?action=upd_status&id=<?= $t['id'] ?>&new_status=<?= $code === 'todo' ? 'progress' : 'done' ?>">➡️</a>
                            <?php endif; ?>
                            
                            <a href="traitement.php?action=delete&id=<?= $t['id'] ?>" onclick="return confirm('Supprimer ?')">🗑️</a>
                        </div>
                    </div>
                <?php endif; endforeach; ?>
            </div>
        <?php endforeach; ?>
    </div>
</body>
</html>