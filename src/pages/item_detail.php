<?php
require '../config/config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

$itemId = $_GET['id'] ?? null;
if (!$itemId) {
    header("Location: ../pages/index.php");
    exit;
}

// Handle edit form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_item'])) {
    $imagePath = $_POST['currentImagePath'] ?: null;

    if (!empty($_FILES['itemImage']['name'])) {
        $uploadDir = '../uploads/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
        $ext = strtolower(pathinfo($_FILES['itemImage']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        if (in_array($ext, $allowed)) {
            $tmpPath = $_FILES['itemImage']['tmp_name'];
            $fileName = uniqid('item_', true) . '.png';
            $gd = match($ext) {
                'jpg', 'jpeg' => imagecreatefromjpeg($tmpPath),
                'png'         => imagecreatefrompng($tmpPath),
                'gif'         => imagecreatefromgif($tmpPath),
            };
            imagepng($gd, $uploadDir . $fileName);
            imagedestroy($gd);
            $imagePath = 'uploads/' . $fileName;
        }
    }

    $stmt = $pdo->prepare("UPDATE items SET itemName=?, itemCategory=?, marketValue=?, originCountry=?, usagePeriod=?, itemHistory=?, hasOriginalLabel=?, itemImagePath=? WHERE itemId=?");
    $stmt->execute([
        $_POST['itemName'],
        $_POST['itemCategory'],
        $_POST['marketValue'] ?: null,
        $_POST['originCountry'],
        $_POST['usagePeriod'],
        $_POST['itemHistory'],
        isset($_POST['hasOriginalLabel']) ? 1 : 0,
        $imagePath,
        $itemId
    ]);
    header("Location: ../pages/item_detail.php?id=$itemId");
    exit;
}

$stmt = $pdo->prepare("SELECT i.*, c.collectionName FROM items i JOIN collections c ON i.collectionId = c.collectionId WHERE i.itemId = ?");
$stmt->execute([$itemId]);
$item = $stmt->fetch();

if (!$item) {
    echo "Obiectul nu a fost gasit.";
    exit;
}

$editMode = isset($_GET['edit']);
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($item['itemName']) ?> - Detalii</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

    <div class="menu">
        <a href="../pages/items.php?id=<?= $item['collectionId'] ?>">← Inapoi la colectie</a>
        <?php if (!$editMode): ?>
            <span style="margin: 0 10px;">|</span>
            <a href="?id=<?= $itemId ?>&edit=1">✏️ Editeaza</a>
        <?php endif; ?>
    </div>

    <h1><?= htmlspecialchars($item['itemName']) ?></h1>
    <p style="color:#888;">Din colectia: <strong><?= htmlspecialchars($item['collectionName']) ?></strong></p>

    <?php if ($editMode): ?>

        <div class="add-container">
            <h3>Editeaza Obiect</h3>
            <form method="post" enctype="multipart/form-data">
                <input type="hidden" name="currentImagePath" value="<?= htmlspecialchars($item['itemImagePath'] ?? '') ?>">

                <label>Nume obiect</label>
                <input type="text" name="itemName" value="<?= htmlspecialchars($item['itemName']) ?>" required>

                <label>Categorie</label>
                <input type="text" name="itemCategory" value="<?= htmlspecialchars($item['itemCategory'] ?? '') ?>">

                <label>Valoare Piata (RON)</label>
                <input type="number" step="0.01" name="marketValue" value="<?= $item['marketValue'] ?>">

                <label>Tara Origine</label>
                <input type="text" name="originCountry" value="<?= htmlspecialchars($item['originCountry'] ?? '') ?>">

                <label>Perioada Utilizare</label>
                <input type="text" name="usagePeriod" value="<?= htmlspecialchars($item['usagePeriod'] ?? '') ?>">

                <label>Istoric</label>
                <textarea name="itemHistory" rows="4"><?= htmlspecialchars($item['itemHistory'] ?? '') ?></textarea>

                <label><input type="checkbox" name="hasOriginalLabel" <?= $item['hasOriginalLabel'] ? 'checked' : '' ?>> Are eticheta originala</label>

                <label>Imagine (lasa gol pentru a pastra imaginea curenta)</label>
                <?php if (!empty($item['itemImagePath'])): ?>
                    <img src="/ObjectCollector-TW/src/<?= htmlspecialchars($item['itemImagePath']) ?>" style="width:80px;height:80px;object-fit:cover;border-radius:4px;display:block;margin-bottom:8px;">
                <?php endif; ?>
                <input type="file" name="itemImage" accept="image/jpeg,image/png,image/gif">

                <button type="submit" name="edit_item">Salveaza modificarile</button>
                <a href="?id=<?= $itemId ?>" style="margin-left:12px;">Anuleaza</a>
            </form>
        </div>

    <?php else: ?>

        <div class="detail-container">

            <div class="detail-image">
                <?php if (!empty($item['itemImagePath'])): ?>
                    <img src="/ObjectCollector-TW/src/<?= htmlspecialchars($item['itemImagePath']) ?>" alt="Imagine">
                <?php else: ?>
                    <div class="no-image">Fara imagine</div>
                <?php endif; ?>
            </div>

            <div class="detail-fields">
                <table>
                    <tr>
                        <th>Categorie</th>
                        <td><?= htmlspecialchars($item['itemCategory'] ?? '—') ?></td>
                    </tr>
                    <tr>
                        <th>Valoare Piata</th>
                        <td><?= $item['marketValue'] ? $item['marketValue'] . ' RON' : '—' ?></td>
                    </tr>
                    <tr>
                        <th>Tara Origine</th>
                        <td><?= htmlspecialchars($item['originCountry'] ?? '—') ?></td>
                    </tr>
                    <tr>
                        <th>Perioada Utilizare</th>
                        <td><?= htmlspecialchars($item['usagePeriod'] ?? '—') ?></td>
                    </tr>
                    <tr>
                        <th>Eticheta Originala</th>
                        <td><?= $item['hasOriginalLabel'] ? '✅ Da' : '❌ Nu' ?></td>
                    </tr>
                    <?php if (!empty($item['itemHistory'])): ?>
                    <tr>
                        <th>Istoric</th>
                        <td><?= nl2br(htmlspecialchars($item['itemHistory'])) ?></td>
                    </tr>
                    <?php endif; ?>
                </table>
            </div>

        </div>

    <?php endif; ?>

</body>
</html>