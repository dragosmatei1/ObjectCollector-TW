<?php
require 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$colId = $_GET['id'] ?? 0;

// Logica pentru adăugare obiect nou
if (isset($_POST['add_item'])) {
    $stmt = $pdo->prepare("INSERT INTO items (collectionId, itemName, itemCategory, marketValue, originCountry) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$colId, $_POST['itemName'], $_POST['itemCategory'], $_POST['marketValue'], $_POST['originCountry']]);
}

// Logica de căutare multi-criterială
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
    <a href="index.php">înapoi la Colecții</a>
    <h2>Gestionare Obiecte</h2>

    <fieldset>
        <legend>Căutare filtrată</legend>
        <form method="get">
            <input type="hidden" name="id" value="<?= $colId ?>">
            <input type="text" name="category" placeholder="Categorie" value="<?= $_GET['category'] ?? '' ?>">
            <input type="text" name="country" placeholder="Țară" value="<?= $_GET['country'] ?? '' ?>">
            <button type="submit">Filtrează</button>
            <a href="items.php?id=<?= $colId ?>">Resetează</a>
        </form>
    </fieldset>

    <h3>Adaugă Obiect</h3>
    <form method="post">
        <input type="text" name="itemName" placeholder="Nume obiect" required>
        <input type="text" name="itemCategory" placeholder="Categorie" required>
        <input type="number" step="0.01" name="marketValue" placeholder="Valoare">
        <input type="text" name="originCountry" placeholder="Țara">
        <button type="submit" name="add_item">Salvează</button>
    </form>

    <hr>
    <table border="1">
        <tr>
            <th>Nume</th>
            <th>Categorie</th>
            <th>Valoare</th>
            <th>Țara</th>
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
    <a href="export.php?type=csv&id=<?= $colId ?>">Export CSV</a> | 
    <a href="export.php?type=pdf&id=<?= $colId ?>">Export PDF</a>
</body>
</html>