<?php
require '../config/config.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

if (isset($_POST['add_collection'])) {
    $stmt = $pdo->prepare("INSERT INTO collections (userId, collectionName, collectionDescription) VALUES (?, ?, ?)");
    $stmt->execute([$_SESSION['user_id'], $_POST['name'], $_POST['desc']]);
}

if (isset($_GET['delete_col'])) {
    $colToDelete = $_GET['delete_col'];
    $userId = $_SESSION['user_id'];

    // 1. Verificăm dacă utilizatorul curent este într-adevăr proprietarul colecției
    $stmtCheck = $pdo->prepare("SELECT collectionId FROM collections WHERE collectionId = ? AND userId = ?");
    $stmtCheck->execute([$colToDelete, $userId]);
    
    if ($stmtCheck->fetch()) {
        // 2. Preluăm căile imaginilor tuturor obiectelor din această colecție
        $stmtImgs = $pdo->prepare("SELECT itemImagePath FROM items WHERE collectionId = ?");
        $stmtImgs->execute([$colToDelete]);
        $images = $stmtImgs->fetchAll();

        // 3. Ștergem fizic fiecare imagine de pe disc
        foreach ($images as $img) {
            if (!empty($img['itemImagePath'])) {
                $filePath = '../' . $img['itemImagePath'];
                if (file_exists($filePath)) {
                    unlink($filePath);
                }
            }
        }

        // 4. Ștergem obiectele din baza de date
        $pdo->prepare("DELETE FROM items WHERE collectionId = ?")->execute([$colToDelete]);

        // 5. Ștergem colecția propriu-zisă
        $pdo->prepare("DELETE FROM collections WHERE collectionId = ?")->execute([$colToDelete]);

        // 6. Refresh pagină
        header("Location: index.php");
        exit;
    }
}

$limit = 10; 
$currentPage = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
if ($currentPage < 1) $currentPage = 1;

$stmtCount = $pdo->prepare("SELECT COUNT(*) FROM collections WHERE userId = ?");
$stmtCount->execute([$_SESSION['user_id']]);
$totalCollections = $stmtCount->fetchColumn();
$totalPages = ceil($totalCollections / $limit);

if ($currentPage > $totalPages && $totalPages > 0) $currentPage = $totalPages;
$offset = ($currentPage - 1) * $limit;

$stmt = $pdo->prepare("SELECT * FROM collections WHERE userId = ? LIMIT $limit OFFSET $offset");
$stmt->execute([$_SESSION['user_id']]);
$collections = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Index</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <h1>Salut, <?= htmlspecialchars($_SESSION['username']) ?>!</h1>
    
    <div class = "menu">
        <a href="../pages/stats.php">Statistici</a>
        <span style="margin: 0 10px;">|</span>
        <a href="../auth/logout.php">Logout</a>
    </div>

    <h3>Creează o colecție nouă</h3>
    <form method="post">
        <input type="text" name="name" placeholder="Nume colecție" required>
        <input type="text" name="desc" placeholder="Descriere">
        <button type="submit" name="add_collection">Adaugă</button>
    </form>

    <hr>
    <h3>Colecțiile tale</h3>
    <ul>
        <?php foreach ($collections as $c): ?>
            <li>
                <strong><?= htmlspecialchars($c['collectionName']) ?></strong>
                <p style="font-size: 0.9em; color: #666; margin: 5px 0;">
                    <?= htmlspecialchars($c['collectionDescription'] ?? 'Fără descriere') ?>
                </p>
                <a href="../pages/items.php?id=<?= $c['collectionId'] ?>">Vezi obiecte</a>
                <a href="?delete_col=<?= $c['collectionId'] ?>" 
                    style="color: #e74c3c; margin-left: 10px;" 
                    onclick="return confirm('ATENȚIE: Ștergerea colecției va șterge automat și toate obiectele/imaginile din ea! Ești sigur?');">
                    Șterge Colecția
                </a>
            </li>
        <?php endforeach; ?>
    </ul>

    <div class="pagination" style="margin: 20px 0; text-align: center;">
        <?php if ($currentPage > 1): ?>
            <a href="?<?= http_build_query(array_merge($_GET, ['page' => $currentPage - 1])) ?>" class="btn-export">« Înapoi</a>
        <?php endif; ?>

        <span style="margin: 0 15px;">Pagina <?= $currentPage ?> din <?= $totalPages ?: 1 ?></span>

        <?php if ($currentPage < $totalPages): ?>
            <a href="?<?= http_build_query(array_merge($_GET, ['page' => $currentPage + 1])) ?>" class="btn-export">Înainte »</a>
        <?php endif; ?>
    </div>
</body>
</html>