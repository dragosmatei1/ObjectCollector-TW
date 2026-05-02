<?php
require 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$colId = $_GET['id'] ?? 0;

if (isset($_POST['add_item'])) {
    $stmt = $pdo->prepare("INSERT INTO items (collectionId, itemName, itemCategory, marketValue, originCountry) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$colId, $_POST['itemName'], $_POST['itemCategory'], $_POST['marketValue'], $_POST['originCountry']]);
}

$query = "SELECT * FROM items WHERE collectionId = ?";
$params = [$colId];

if (!empty($_GET['category'])) {
    $query .= " AND itemCategory LIKE ?";
    $params[] = "%" . $_GET['category'] . "%";
}
if (!empty($_GET['country'])) {
    $query .= " AND originCountry = ?";
    $params[] = $_GET['country'];
}

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$items = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Items</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <a href="index.php">Înapoi la Colecții</a>
    <h2>Gestionare Obiecte</h2>

    <?php if (isset($_GET['msg']) && $_GET['msg'] == 'Import-reusit'): ?>
        <div style="background-color: #d4edda; color: #155724; padding: 10px; border: 1px solid #c3e6cb; border-radius: 5px; margin-bottom: 15px;">
            ✅ Datele din fișierul CSV au fost importate cu succes în baza de date!
        </div>
    <?php endif; ?>

    <div class = "forms-container">
        <fieldset>
            <legend>Căutare</legend>
            <form method="get">
                <input type="hidden" name="id" value="<?= $colId ?>">
                <input type="text" name="category" placeholder="Categorie" value="<?= $_GET['category'] ?? '' ?>">
                <input type="text" name="country" placeholder="Țară" value="<?= $_GET['country'] ?? '' ?>">
                <button type="submit">Filtrează</button>
                <a href="items.php?id=<?= $colId ?>">Resetează</a>
            </form>
        </fieldset>

        <div class = "add-container">
            <h3>Adaugă Obiect</h3>
            <form method="post">
                <input type="text" name="itemName" placeholder="Nume obiect" required>
                <input type="text" name="itemCategory" placeholder="Categorie" required>
                <input type="number" step="0.01" name="marketValue" placeholder="Valoare Piață">
                <input type="text" name="originCountry" placeholder="Țara Origine">
                <button type="submit" name="add_item">Salvează</button>
            </form>
        </div>

        <fieldset>
            <legend>Importă obiecte din CSV</legend>
                <form action="import.php" method="post" enctype="multipart/form-data">
                    <input type="hidden" name="collectionId" value="<?= $colId ?>">
                    <label>Alege fișierul .csv:</label>
                    <input type="file" name="csv_file" accept=".csv" required>
                    <button type="submit">Încarcă și Importă</button>
                </form>
        </fieldset>
    </div>

    <table>
        <tr>
            <th>Nume</th>
            <th>Categorie</th>
            <th>Valoare Piață</th>
            <th>Țara Origine</th>
        </tr>
        <?php foreach ($items as $item): ?>
        <tr>
            <td><?= htmlspecialchars($item['itemName']) ?></td>
            <td><?= htmlspecialchars($item['itemCategory']) ?></td>
            <td><?= $item['marketValue'] ?></td>
            <td><?= htmlspecialchars($item['originCountry']) ?></td>
        </tr>
        <?php endforeach; ?>
    </table>

    <br>
    <div class="export-links">
        <a href="export.php?type=csv&id=<?= $colId ?>">Export CSV</a> 
        <span style="margin: 0 10px;">|</span>
    <a href="export.php?type=pdf&id=<?= $colId ?>">Export PDF</a>
</div>
</body>
</html>