<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($item->itemName) ?> - Detalii</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="menu">
        <a href="items.php?id=<?= $item->collectionId ?>&page=<?= $page ?>">← Înapoi la colecție</a>
        <?php if (!$editMode): ?>
            <?php if ($isOwner): ?>
                <span style="margin: 0 10px;">|</span>
                <a href="?id=<?= $itemId ?>&edit=1">Editează</a>
                <span style="margin: 0 10px;">|</span>
                <a href="?id=<?= $itemId ?>&delete=1" 
                    style="color: #e74c3c;" 
                    onclick="return confirm('ATENȚIE: Obiectul va fi șters definitiv! Ești sigur?');">
                    Șterge
                </a>
            <?php endif; ?>
        <?php else: ?>
            <span style="margin: 0 10px;">|</span>
            <a href="?id=<?= $itemId ?>">Anulează</a>
        <?php endif; ?>
    </div>

    <h1><?= htmlspecialchars($item->itemName) ?></h1>
    <p style="color:#888;">Din colectia: <strong><?= htmlspecialchars($item->collectionName) ?></strong></p>

    <?php if ($editMode): ?>

        <div class="add-container">
            <h3>Editează Obiect</h3>
            <form method="post" enctype="multipart/form-data">
                <input type="hidden" name="currentImagePath" value="<?= htmlspecialchars($item->itemImagePath ?? '') ?>">
                <input type="text" name="itemName" placeholder="Denumire Obiect" value="<?= htmlspecialchars($item->itemName) ?>" required>
                <input type="text" name="itemCategory" placeholder="Categorie" value="<?= htmlspecialchars($item->itemCategory ?? '') ?>" required>
                <input type="number" step="0.01" name="marketValue" placeholder="Valoare Piața (RON)" value="<?= $item->marketValue ?>" required>
                <input type="text" name="originCountry" placeholder="Tară Origine" value="<?= htmlspecialchars($item->originCountry ?? '') ?>" required>
                <input type="text" name="usagePeriod" placeholder="Perioadă Utilizare" value="<?= htmlspecialchars($item->usagePeriod ?? '') ?>" required>
                <textarea name="itemHistory" placeholder="Istoric" rows="3"><?= htmlspecialchars($item->itemHistory ?? '') ?></textarea>
                <label><input type="checkbox" name="hasOriginalLabel" <?= $item->hasOriginalLabel ? 'checked' : '' ?>> Etichetă originală</label>
                <label>Imagine Nouă</label>
                <?php if (!empty($item->itemImagePath)): ?>
                    <img src="<?= htmlspecialchars($item->itemImagePath) ?>" style="width:80px;height:80px;object-fit:cover;border-radius:4px;display:block;margin-bottom:8px;">
                <?php endif; ?>
                <input type="file" name="itemImage" accept="image/jpeg,image/png,image/gif">

                <button type="submit" name="edit_item">Salvează modificările</button>
            </form>
        </div>

    <?php else: ?>

        <div class="detail-container">
            <div class="detail-image">
                <?php if (!empty($item->itemImagePath)): ?>
                    <img src="<?= htmlspecialchars($item->itemImagePath) ?>" alt="Imagine">
                <?php else: ?>
                    <div class="no-image">Fără imagine</div>
                <?php endif; ?>
            </div>

            <div class="detail-fields">
                <table>
                    <tr>
                        <th>Categorie</th>
                        <td><?= htmlspecialchars($item->itemCategory ?? '—') ?></td>
                    </tr>
                    <tr>
                        <th>Valoare Piată</th>
                        <td><?= $item->marketValue ? $item->marketValue . ' RON' : '—' ?></td>
                    </tr>
                    <tr>
                        <th>Țară Origine</th>
                        <td><?= htmlspecialchars($item->originCountry ?? '—') ?></td>
                    </tr>
                    <tr>
                        <th>Perioadă Utilizare</th>
                        <td><?= htmlspecialchars($item->usagePeriod ?? '—') ?></td>
                    </tr>
                    <tr>
                        <th>Etichetă Originală</th>
                        <td><?= $item->hasOriginalLabel ? '✅ Da' : '❌ Nu' ?></td>
                    </tr>
                    <?php if (!empty($item->itemHistory)): ?>
                    <tr>
                        <th>Istoric</th>
                        <td><?= nl2br(htmlspecialchars($item->itemHistory)) ?></td>
                    </tr>
                    <?php endif; ?>
                </table>
            </div>
        </div>

    <?php endif; ?>

</body>
</html>