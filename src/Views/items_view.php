<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Obiecte Colecție</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="items-layout">

    <div class="items-topbar">
        <div class="menu">
            <a href="index.php">← Înapoi la Colecții</a>
            <span style="margin: 0 10px;">|</span>
            <a href="stats.php">Statistici</a>
            <span style="margin: 0 10px;">|</span>
            <a href="logout.php">Logout</a>
        </div>

        <?php if (isset($_GET['msg']) && $_GET['msg'] == 'Import-reusit'): ?>
            <div class="alert-success">Datele din fișierul CSV au fost importate cu succes!</div>
        <?php endif; ?>

        <?php if ($isOwner && $isShared): ?>
            <div class="share-bar">
                <strong>Link partajare:</strong>
                <code><?= "http://" . $_SERVER['HTTP_HOST'] . "/ObjectCollector-TW/public/items.php?id=" . $colId ?></code>
                <a href="?id=<?= $colId ?>&toggle_shared=0" class="badge badge-green">Publică</a>
            </div>
        <?php elseif ($isOwner): ?>
            <div class="share-bar">
                <strong>Colecție privată.</strong>
                <a href="?id=<?= $colId ?>&toggle_shared=1" class="badge badge-red">Privată</a>
            </div>
        <?php endif; ?>
    </div>

    <div class="items-body">
    <aside class="sidebar">

        <div class="sidebar-box">
            <div class="sidebar-box-title">🔍 Căutare</div>
            <form method="get">
                <input type="hidden" name="id" value="<?= $colId ?>">
                <input type="text" name="name" placeholder="Denumire Obiect" value="<?= htmlspecialchars($_GET['name'] ?? '') ?>">
                <input type="text" name="category" placeholder="Categorie" value="<?= htmlspecialchars($_GET['category'] ?? '') ?>">
                <input type="text" name="country" placeholder="Țară" value="<?= htmlspecialchars($_GET['country'] ?? '') ?>">
                <input type="text" name="period" placeholder="Perioadă utilizare" value="<?= htmlspecialchars($_GET['period'] ?? '') ?>">
                <label class="price-label">Interval preț (RON):</label>
                <div class="price-range">
                    <input type="number" step="0.01" name="min_price" placeholder="Min" value="<?= htmlspecialchars($_GET['min_price'] ?? '') ?>">
                    <span>—</span>
                    <input type="number" step="0.01" name="max_price" placeholder="Max" value="<?= htmlspecialchars($_GET['max_price'] ?? '') ?>">
                </div>
                <label class="checkbox-label">
                    <input type="checkbox" name="eticheta" value="1" <?= isset($_GET['eticheta']) ? 'checked' : '' ?>>
                    Etichetă originală
                </label>
                <button type="submit">Filtrează</button>
                <a href="items.php?id=<?= $colId ?>" class="btn-reset">Resetează</a>
            </form>
        </div>

        <?php if ($isOwner): ?>
        <div class="sidebar-box">
            <div class="sidebar-box-title">➕ Adaugă Obiect</div>
            <?php if ($addError): ?>
                <p class="error"><?= htmlspecialchars($addError) ?></p>
            <?php endif; ?>
            <form method="post" enctype="multipart/form-data">
                <input type="text" name="itemName" placeholder="Denumire Obiect" value="<?= htmlspecialchars($_POST['itemName'] ?? '') ?>" required>
                <input type="text" name="itemCategory" placeholder="Categorie" value="<?= htmlspecialchars($_POST['itemCategory'] ?? '') ?>" required>
                <input type="number" step="0.01" name="marketValue" placeholder="Valoare Piață (RON)" value="<?= htmlspecialchars($_POST['marketValue'] ?? '') ?>" required>
                <input type="text" name="originCountry" placeholder="Țara Origine" value="<?= htmlspecialchars($_POST['originCountry'] ?? '') ?>">
                <input type="text" name="usagePeriod" placeholder="Perioadă utilizare" value="<?= htmlspecialchars($_POST['usagePeriod'] ?? '') ?>">
                <textarea name="itemHistory" placeholder="Istoric obiect" rows="3"><?= htmlspecialchars($_POST['itemHistory'] ?? '') ?></textarea>
                <label class="checkbox-label">
                    <input type="checkbox" name="hasOriginalLabel" <?= isset($_POST['hasOriginalLabel']) ? 'checked' : '' ?>>
                    Etichetă originală
                </label>
                <label>Imagine:</label>
                <input type="file" name="itemImage" accept="image/jpeg,image/png,image/gif">
                <button type="submit" name="add_item">Salvează</button>
            </form>
        </fieldset>

        <div class="sidebar-box" style="margin-top: 16px;">
            <div class="sidebar-box-title">📥 Import Date (CSV / JSON)</div>
    
            <form action="import.php" method="post" enctype="multipart/form-data" style="margin-bottom: 16px;">
                <input type="hidden" name="collectionId" value="<?= $colId ?>">
                <span style="font-size: 12px; display: block; margin-bottom: 4px;">Fișier CSV:</span>
                <input type="file" name="csv_file" accept=".csv" required>
                <button type="submit" style="margin-top: 4px;">Importă CSV</button>
            </form>

            <hr style="border: 0; border-top: 1px solid #ddd; margin: 12px 0;">

            <form action="import.php" method="post" enctype="multipart/form-data">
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

        <?php if (empty($items)): ?>
            <p class="no-items">Nu există obiecte în această colecție.</p>
        <?php else: ?>
        <div class="items-grid">
            <?php foreach ($items as $item): ?>
            <div class="item-card">
                <div class="item-card-category"><?= htmlspecialchars($item->itemCategory) ?></div>

                <div class="item-card-image">
                    <?php if (!empty($item->itemImagePath)): ?>
                        <img src="/ObjectCollector-TW/public/<?= htmlspecialchars($item->itemImagePath) ?>" alt="<?= htmlspecialchars($item->itemName) ?>">
                    <?php else: ?>
                        <div class="no-image-placeholder">Fără imagine</div>
                    <?php endif; ?>
                </div>

                <div class="item-card-body">
                    <div class="item-card-name"><?= htmlspecialchars($item->itemName) ?></div>

                    <div class="item-card-period"><?= !empty($item->usagePeriod) ? htmlspecialchars($item->usagePeriod) : '&nbsp;' ?></div>

                    <div class="item-card-badges">
                        <span class="badge-eticheta">ETICHETĂ</span>
                        <?php if ($item->hasOriginalLabel): ?>
                            <span class="badge-check">✅</span>
                        <?php else: ?>
                            <span class="badge-x">❌</span>
                        <?php endif; ?>
                    </div>

                    <div class="item-card-footer">
                        <span class="item-card-country"><?= htmlspecialchars($item->originCountry) ?></span>
                        <span class="item-card-value"><?= $item->marketValue ? number_format($item->marketValue, 2) . ' RON' : '—' ?></span>
                    </div>

                    <a href="item_detail.php?id=<?= $item->itemId ?>" class="item-card-link">Vezi detalii</a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="pagination">
            <?php if ($currentPage > 1): ?>
                <a href="?<?= http_build_query(array_merge($_GET, ['page' => $currentPage - 1])) ?>" class="btn-export">« Înapoi</a>
            <?php endif; ?>
            <span>Pagina <?= $currentPage ?> din <?= $totalPages ?: 1 ?></span>
            <?php if ($currentPage < $totalPages): ?>
                <a href="?<?= http_build_query(array_merge($_GET, ['page' => $currentPage + 1])) ?>" class="btn-export">Înainte »</a>
            <?php endif; ?>
        </div>
        <?php endif; ?>

    </main>
    </div>
</div>

<script>
    window.addEventListener('pageshow', function(e) {
        if (e.persisted) {
            document.querySelectorAll('.sidebar form input, .sidebar form textarea').forEach(function(el) {
                if (el.type === 'checkbox') { el.checked = false; }
                else if (el.type !== 'hidden') { el.value = ''; }
            });
        }
    });
</script>
</body>
</html>