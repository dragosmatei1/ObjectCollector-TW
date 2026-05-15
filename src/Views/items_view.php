<!DOCTYPE html>
<html>
<head>
    <title>Items</title>
    <link rel="stylesheet" href="style.css"> </head>
<body>
    <a href="index.php">Înapoi la Colecții</a>
    <h2>Gestionare Obiecte</h2>

    <?php if (isset($_GET['msg']) && $_GET['msg'] == 'Import-reusit'): ?>
        <div style="background-color: #d4edda; color: #155724; padding: 10px; border: 1px solid #c3e6cb; border-radius: 5px; margin-bottom: 15px;">
            Datele din fișierul CSV au fost importate cu succes în baza de date!
        </div>
    <?php endif; ?>

    <?php if ($isOwner): ?>
        <div style="background: #f8f9fa; padding: 15px; border-radius: 8px; border: 1px solid #ddd; margin-bottom: 20px;">
            <strong>Setări Partajare:</strong>
            <a href="?id=<?= $colId ?>&toggle_shared=<?= $isShared ? '0' : '1' ?>" 
            style="display: inline-block; padding: 5px 10px; background: <?= $isShared ? '#2ecc71' : '#e74c3c' ?>; color: white; border-radius: 4px; margin-left: 10px; text-decoration: none;">
            <?= $isShared ? 'Publică' : 'Privată' ?>
            </a>

            <?php if ($isShared): ?>
                <div style="margin-top: 10px;">
                     <strong>Link de partajare:</strong> 
                    <code><?= "http://" . $_SERVER['HTTP_HOST'] . "/ObjectCollector-TW/public/items.php?id=" . $colId ?></code>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <div class="forms-container">
        <fieldset>
            <legend>Căutare</legend>
            <form method="get">
                <input type="hidden" name="id" value="<?= $colId ?>">
                <input type="text" name="name" placeholder="Denumire Obiect" value="<?= $_GET['name'] ?? '' ?>">
                <input type="text" name="category" placeholder="Categorie" value="<?= $_GET['category'] ?? '' ?>">
                <input type="text" name="country" placeholder="Țară" value="<?= $_GET['country'] ?? '' ?>">
                <input type="text" name="period" placeholder="Perioadă utilizare" value="<?= $_GET['period'] ?? '' ?>">
                <div style="margin: 10px 0; display: inline-block; vertical-align: middle;">
                    <label>Interval preț (RON):</label>
                    <input type="number" step="0.01" name="min_price" placeholder="Min" style="width: 80px;" value="<?= $_GET['min_price'] ?? '' ?>">
                    <span> - </span>
                    <input type="number" step="0.01" name="max_price" placeholder="Max" style="width: 80px;" value="<?= $_GET['max_price'] ?? '' ?>">
                </div>
                <label>
                    <input type="checkbox" name="eticheta" value="1" <?= isset($_GET['eticheta']) ? 'checked' : '' ?>>
                    Etichetă originală
                </label>
                <button type="submit">Filtrează</button>
                <a href="items.php?id=<?= $colId ?>">Resetează</a>
            </form>
        </fieldset>

        <?php if ($isOwner): ?>
            <div class="add-container">
                <h3>Adaugă Obiect</h3>
                <?php if ($addError): ?>
                    <p style="color:red;"><?= htmlspecialchars($addError) ?></p>
                <?php endif; ?>
                <form method="post" enctype="multipart/form-data">
                    <input type="text" name="itemName" placeholder="Denumire Obiect" value="<?= htmlspecialchars($_POST['itemName'] ?? '') ?>" required>
                    <input type="text" name="itemCategory" placeholder="Categorie" value="<?= htmlspecialchars($_POST['itemCategory'] ?? '') ?>" required>
                    <input type="number" step="0.01" name="marketValue" placeholder="Valoare Piață(RON)" value="<?= htmlspecialchars($_POST['marketValue'] ?? '') ?>" required>
                    <input type="text" name="originCountry" placeholder="Țara Origine" value="<?= htmlspecialchars($_POST['originCountry'] ?? '') ?>" required>
                    <input type="text" name="usagePeriod" placeholder="Perioadă utilizare" value="<?= htmlspecialchars($_POST['usagePeriod'] ?? '') ?>" required>
                    <textarea name="itemHistory" placeholder="Istoric obiect" rows="3"><?= htmlspecialchars($_POST['itemHistory'] ?? '') ?></textarea>
                    <label><input type="checkbox" name="hasOriginalLabel" <?= isset($_POST['hasOriginalLabel']) ? 'checked' : '' ?>> Eticheta originală</label>
                    <label>Imagine obiect:</label>
                    <input type="file" name="itemImage" accept="image/*">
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
    <?php endif; ?>

    <table>
        <tr>
            <th>Imagine</th>
            <th>Denumire Obiect</th>
            <th>Categorie</th>
            <th>Valoare Piață</th>
            <th>Țara Origine</th>
            <th>Perioadă Utilizare</th>
            <th>Etichetă</th>
            <th>Detalii</th>
        </tr>
        <?php foreach ($items as $item): ?>
        <tr>
            <td>
                <?php if (!empty($item->itemImagePath)): ?> <img src="/ObjectCollector-TW/public/<?= htmlspecialchars($item->itemImagePath) ?>" alt="Imagine" style="width:60px;height:60px;object-fit:cover;border-radius:4px;">
                <?php else: ?>
                    <span style="color:#aaa;">—</span>
                <?php endif; ?>
            </td>
            <td><?= htmlspecialchars($item->itemName) ?></td>
            <td><?= htmlspecialchars($item->itemCategory) ?></td>
            <td><?= $item->marketValue ? $item->marketValue . ' RON' : '—' ?></td> <td><?= htmlspecialchars($item->originCountry) ?></td>
            <td><?= htmlspecialchars($item->usagePeriod) ?></td>
            <td><?= $item->hasOriginalLabel ? '✅' : '❌' ?></td>
            <td><a href="item_detail.php?id=<?= $item->itemId ?>">Vezi detalii</a></td> </tr>
        <?php endforeach; ?>
    </table>

    <div class="pagination" style="margin: 20px 0; text-align: center;">
        <?php if ($currentPage > 1): ?>
            <a href="?<?= http_build_query(array_merge($_GET, ['page' => $currentPage - 1])) ?>" class="btn-export">« Înapoi</a>
        <?php endif; ?>

        <span style="margin: 0 15px;">Pagina <?= $currentPage ?> din <?= $totalPages ?: 1 ?></span>

        <?php if ($currentPage < $totalPages): ?>
            <a href="?<?= http_build_query(array_merge($_GET, ['page' => $currentPage + 1])) ?>" class="btn-export">Înainte »</a>
        <?php endif; ?>
    </div>

    <br>
    <div class="export-links">
        <a href="export.php?type=csv&id=<?= $colId ?>">Export CSV</a>
        <span style="margin: 0 10px;">|</span>
        <a href="export.php?type=pdf&id=<?= $colId ?>">Export PDF</a>
    </div>
    
    <script>
        window.addEventListener('pageshow', function(e) {
            if (e.persisted) {
                document.querySelectorAll('.add-container form input, .add-container form textarea').forEach(function(el) {
                    if (el.type === 'checkbox') { el.checked = false; } else { el.value = ''; }
                });
            }
        });
    </script>
</body>
</html>