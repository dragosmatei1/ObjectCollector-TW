<?php
require 'config.php';
if (!isset($_SESSION['user_id'])) header("Location: login.php");

// Luăm top 10 categorii
$stmt = $pdo->query("SELECT itemCategory, COUNT(*) as total FROM items GROUP BY itemCategory ORDER BY total DESC LIMIT 10");
$rankings = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Stats</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <a href="index.php">Înapoi la Dashboard</a>
    <h1>Clasament Categorii Populare</h1>
    
    <table border="1">
        <tr>
            <th>Categorie</th>
            <th>Număr Obiecte</th>
        </tr>
        <?php foreach ($rankings as $r): ?>
        <tr>
            <td><?= htmlspecialchars($r['itemCategory']) ?></td>
            <td><?= $r['total'] ?></td>
        </tr>
        <?php endforeach; ?>
    </table>

    <p>Poți vedea acest clasament și sub formă de <a href="rss.php" target="_blank">Flux RSS</a>.</p>
</body>
</html>