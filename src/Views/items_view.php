<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($collection->collectionName) ?> - Obiecte</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="items-layout" id="main-layout-container" data-collection-id="<?= $colId ?>">

        <div class="items-topbar">
            <div class="menu">
                <a href="index.php">← Înapoi la Colecții</a>
                <span style="margin: 0 10px;">|</span>
                <a href="stats.php">Statistici</a>
                <span style="margin: 0 10px;">|</span>
                <a href="logout.php">Logout</a>
            </div>

            <div id="alert-container"></div>

            <div id="sharing-status-container">
                <?php if ($isOwner): ?>
                    <?php if ($isShared): ?>
                        <div class="share-bar">
                            <strong>Link partajare:</strong>
                            <code id="share-link-url"><?= "http://" . $_SERVER['HTTP_HOST'] . "/ObjectCollector-TW/public/items.php?id=" . $colId ?></code>
                            <button class="btn-copy-link badge" style="background-color: #007bff; color: white; cursor: pointer;">Copiază Link</button>
                            <button class="btn-toggle-share badge badge-green" data-status="0" style="border:none; cursor:pointer;">Publică</button>
                        </div>
                    <?php else: ?>
                        <div class="share-bar">
                            <strong>Colecție privată.</strong>
                            <button class="btn-toggle-share badge badge-red" data-status="1" style="border:none; cursor:pointer;">Privată</button>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>

        <div class="items-body">
        <aside class="sidebar">

            <div class="sidebar-box">
                <div class="sidebar-box-title">🔍 Căutare & Filtrare</div>
                <form id="filter-form">
                    <input type="text" name="name" placeholder="Denumire Obiect">
                    <input type="text" name="category" placeholder="Categorie">
                    <input type="text" name="country" placeholder="Țară">
                    <input type="text" name="period" placeholder="Perioadă utilizare">
                    <label class="price-label">Interval preț (RON):</label>
                    <div class="price-range">
                        <input type="number" step="10" min="0" name="min_price" placeholder="Min">
                        <span>—</span>
                        <input type="number" step="10" min="0" name="max_price" placeholder="Max">
                    </div>
                    <label class="checkbox-label">
                        <input type="checkbox" name="eticheta" value="1">
                        Etichetă originală
                    </label>
                    <button type="submit">Filtrează</button>
                    <button type="button" id="btn-reset-filters">Resetează</button>
                </form>
            </div>

            <?php if ($isOwner): ?>
            <div class="sidebar-box">
                <div class="sidebar-box-title">➕ Adaugă Obiect</div>
                <form id="add-item-form">
                    <input type="text" name="itemName" placeholder="Denumire Obiect" required>
                    <input type="text" name="itemCategory" placeholder="Categorie" required>
                    <input type="number" step="0.01" name="marketValue" placeholder="Valoare Piață (RON)" required>
                    <input type="text" name="originCountry" placeholder="Țara Origine">
                    <input type="text" name="usagePeriod" placeholder="Perioadă utilizare">
                    <textarea name="itemHistory" placeholder="Istoric obiect" rows="3"></textarea>
                    <label class="checkbox-label">
                        <input type="checkbox" name="hasOriginalLabel" value="1">
                        Etichetă originală
                    </label>
                    <label>Imagine:</label>
                    <input type="file" name="itemImage" accept="image/jpeg,image/png,image/gif">
                    <button type="submit">Salvează</button>
                </form>
            </div>

            <div class="sidebar-box" style="margin-top: 16px;">
                <div class="sidebar-box-title">📥 Import Date (CSV / JSON)</div>
                <form id="import-csv-form" method="POST" style="margin-bottom: 16px;">
                    <input type="hidden" name="collectionId" value="<?= $colId ?>">
                    <span style="font-size: 12px; display: block; margin-bottom: 4px;">Fișier CSV:</span>
                    <input type="file" name="csv_file" accept=".csv" required>
                    <button type="submit" style="margin-top: 4px;">Importă CSV</button>
                </form>
                <hr style="border: 0; border-top: 1px solid #ddd; margin: 12px 0;">
                <form id="import-json-form" method="POST">
                    <input type="hidden" name="collectionId" value="<?= $colId ?>">
                    <span style="font-size: 12px; display: block; margin-bottom: 4px;">Fișier JSON:</span>
                    <input type="file" name="json_file" accept=".json" required>
                    <button type="submit" style="margin-top: 4px;">Importă JSON</button>
                </form>
            </div>

            <div class="export-links" style="margin-top: 16px;">
                <a href="export.php?type=csv&id=<?= $colId ?>" class="btn-export">⬇ Export CSV</a>
                <a href="export.php?type=json&id=<?= $colId ?>" class="btn-export">⬇ Export JSON</a>
                <a href="export.php?type=pdf&id=<?= $colId ?>" class="btn-export">⬇ Export PDF</a>
            </div>
            <?php endif; ?>

        </aside>

        <main class="items-main">
            <div id="items-grid-container"></div>
            <div id="pagination-container" class="pagination" style="margin: 20px 0; text-align: center;"></div>
        </main>
        </div>
    </div>

    <script src="js/items.js"></script>
</body>
</html>