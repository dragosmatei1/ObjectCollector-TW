<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($collection->collectionName) ?> - Obiecte</title>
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

            <div id="alert-container"></div>

            <div id="sharing-status-container">
                <?php if ($isOwner): ?>
                    <?php if ($isShared): ?>
                        <div class="share-bar">
                            <strong>Link partajare:</strong>
                            <code id="share-link-url"><?= "http://" . $_SERVER['HTTP_HOST'] . "/ObjectCollector-TW/public/items.php?id=" . $colId ?></code>
                            <button onclick="copyShareLink(this)" class="badge" style="background-color: #007bff; color: white; cursor: pointer;">Copiază Link</button>
                            <button onclick="toggleSharingAsync(0)" class="badge badge-green" style="border:none; cursor:pointer;">Publică</button>
                        </div>
                    <?php else: ?>
                        <div class="share-bar">
                            <strong>Colecție privată.</strong>
                            <button onclick="toggleSharingAsync(1)" class="badge badge-red" style="border:none; cursor:pointer;">Privată</button>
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

    <script>
        const currentCollectionId = <?= (int)$colId ?>;
        let globalCurrentPage = 1;

        function toggleSharingAsync(targetStatus) {
            const formData = new FormData();
            formData.append('action', 'toggle_sharing');
            formData.append('collectionId', currentCollectionId);
            formData.append('isShared', targetStatus);

            fetch('api_items.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(result => {
                if (result.success) {
                    renderSharingBar(result.isShared);
                } else {
                    alert('Eroare: ' + result.message);
                }
            })
            .catch(error => console.error('Eroare partajare:', error));
        }

        async function copyShareLink(btnElement) {
            const linkText = document.getElementById('share-link-url').innerText;
            
            const originalText = btnElement.innerText;
            const originalBg = btnElement.style.backgroundColor;

            try {
                if (navigator.clipboard && window.isSecureContext) {
                    await navigator.clipboard.writeText(linkText);
                } else {
                    const textArea = document.createElement("textarea");
                    textArea.value = linkText;
                    textArea.style.position = "fixed";
                    textArea.style.top = "-9999px";
                    textArea.style.left = "-9999px";
                    
                    document.body.appendChild(textArea);
                    textArea.focus();
                    textArea.select();
                    
                    document.execCommand('copy');
                    textArea.remove();
                }

                btnElement.innerText = 'Copiat! ✔️';
                btnElement.style.backgroundColor = '#28a745';
                btnElement.style.transition = 'all 0.2s ease';

                setTimeout(() => {
                    btnElement.innerText = originalText;
                    btnElement.style.backgroundColor = originalBg;
                }, 2000);

            } catch (err) {
                console.error('Eroare la copiere: ', err);
                showAlert('Browserul tău a blocat copierea automată.', 'error');
            }
        }

        function renderSharingBar(isShared) {
            const container = document.getElementById('sharing-status-container');
            if (!container) return;

            const fullUrl = `http://${window.location.host}/ObjectCollector-TW/public/items.php?id=${currentCollectionId}`;

            if (isShared) {
                container.innerHTML = `
                    <div class="share-bar">
                        <strong>Link partajare:</strong>
                        <code id="share-link-url">${fullUrl}</code>
                        <button onclick="copyShareLink()" class="badge" style="background-color: #007bff; color: white; border: none; cursor: pointer; padding: 4px 8px; border-radius: 4px; margin-left: 5px;">Copiază Link</button>
                        <button onclick="toggleSharingAsync(0)" class="badge badge-green" style="border:none; cursor:pointer;">Publică</button>
                    </div>`;
            } else {
                container.innerHTML = `
                    <div class="share-bar">
                        <strong>Colecție privată.</strong>
                        <button onclick="toggleSharingAsync(1)" class="badge badge-red" style="border:none; cursor:pointer;">Privată</button>
                    </div>`;
            }
        }

        function loadItemsAsync(page = 1) {
            globalCurrentPage = page;
            const gridContainer = document.getElementById('items-grid-container');
            const paginationContainer = document.getElementById('pagination-container');

            if (!gridContainer) return;

            const filterForm = document.getElementById('filter-form');
            const formData = new URLSearchParams(filterForm ? new FormData(filterForm) : []);
            formData.append('id', currentCollectionId);
            formData.append('page', page);

            gridContainer.innerHTML = '<p class="no-items">Se încarcă obiectele...</p>';

            fetch(`api_items.php?${formData.toString()}`)
                .then(response => {
                    if (response.status === 401 || response.status === 403) {
                        window.location.href = 'login.php';
                        throw new Error('Redirecting to login...');
                    }
                    
                    if (!response.ok) return response.text().then(text => { throw new Error(text) });
                    return response.text();
                })
                .then(rawText => {
                    try {
                        const data = JSON.parse(rawText);
                        gridContainer.innerHTML = '';
                        if (paginationContainer) paginationContainer.innerHTML = '';

                        const items = data.items || [];
                        const currentPage = data.currentPage || 1;
                        const totalPages = data.totalPages || 1;

                        if (items.length === 0) {
                            gridContainer.innerHTML = '<p class="no-items">Nu există obiecte care să se potrivească criteriilor.</p>';
                            return;
                        }

                        let gridHtml = '<div class="items-grid">';
                        items.forEach(item => {
                            const imageHtml = item.itemImagePath 
                                ? `<img src="/ObjectCollector-TW/public/${escapeHtml(item.itemImagePath)}" alt="${escapeHtml(item.itemName)}">`
                                : `<div class="no-image-placeholder">Fără imagine</div>`;
                            
                            const badgeLabel = item.hasOriginalLabel 
                                ? `<span class="badge-check">✅</span>` 
                                : `<span class="badge-x">❌</span>`;

                            const valueFormated = item.marketValue 
                                ? parseFloat(item.marketValue).toFixed(2) + ' RON' 
                                : '—';

                            gridHtml += `
                                <div class="item-card">
                                    <div class="item-card-category">${escapeHtml(item.itemCategory)}</div>
                                    <div class="item-card-image">${imageHtml}</div>
                                    <div class="item-card-body">
                                        <div class="item-card-name">${escapeHtml(item.itemName)}</div>
                                        <div class="item-card-period">${escapeHtml(item.usagePeriod || ' ')}</div>
                                        <div class="item-card-badges">
                                            <span class="badge-eticheta">ETICHETĂ</span>
                                            ${badgeLabel}
                                        </div>
                                        <div class="item-card-footer">
                                            <span class="item-card-country">${escapeHtml(item.originCountry || '—')}</span>
                                            <span class="item-card-value">${valueFormated}</span>
                                        </div>
                                        <a href="item_detail.php?id=${item.itemId}&page=${currentPage}" class="item-card-link">Vezi detalii</a>
                                    </div>
                                </div>
                            `;
                        });
                        gridHtml += '</div>';
                        gridContainer.innerHTML = gridHtml;

                        if (totalPages > 1 && paginationContainer) {
                            renderPagination(currentPage, totalPages);
                        }
                    } catch (jsonError) {
                        gridContainer.innerHTML = `
                            <div style="color: #721c24; background-color: #f8d7da; border: 1px solid #f5c6cb; padding: 15px; border-radius: 4px; text-align: left;">
                                <strong>⚠️ Eroare internă PHP detectată în api_items.php:</strong>
                                <pre style="white-space: pre-wrap; margin-top: 10px; font-family: monospace; font-size: 13px; color: #000;">${escapeHtml(rawText)}</pre>
                            </div>`;
                    }
                })
                .catch(error => {
                    gridContainer.innerHTML = `<div class="error" style="color:red; padding:10px;">Eroare critică: ${escapeHtml(error.message)}</div>`;
                });
        }

        function renderPagination(currentPage, totalPages) {
            const container = document.getElementById('pagination-container');
            if (!container) return;
            
            let html = '';
            if (currentPage > 1) {
                html += `<a href="#" class="btn-export" onclick="loadItemsAsync(${currentPage - 1}); return false;">« Înapoi</a>`;
            }
            
            html += `<span style="margin: 0 15px;">Pagina ${currentPage} din ${totalPages}</span>`;
            
            if (currentPage < totalPages) {
                html += `<a href="#" class="btn-export" onclick="loadItemsAsync(${currentPage + 1}); return false;">Înainte »</a>`;
            }
            container.innerHTML = html;
        }

        document.addEventListener('DOMContentLoaded', function() {
            const filterForm = document.getElementById('filter-form');
            if (filterForm) {
                filterForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    loadItemsAsync(1);
                });
            }

            const btnReset = document.getElementById('btn-reset-filters');
            if (btnReset && filterForm) {
                btnReset.addEventListener('click', function() {
                    filterForm.reset();
                    loadItemsAsync(1);
                });
            }

            const addForm = document.getElementById('add-item-form');
            if (addForm) {
                addForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    const formData = new FormData(this);
                    formData.append('collectionId', currentCollectionId);

                    fetch('api_items.php', {
                        method: 'POST',
                        body: formData
                    })
                    .then(response => response.json())
                    .then(result => {
                        if (result.success) {
                            addForm.reset();
                            showAlert('Obiectul a fost adăugat cu succes!', 'success');
                            loadItemsAsync(1);
                        } else {
                            alert('Eroare: ' + result.message);
                        }
                    })
                    .catch(error => console.error('Eroare adăugare:', error));
                });
            }

            const csvForm = document.getElementById('import-csv-form');
            if (csvForm) {
                csvForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    const formData = new FormData(this);
                    formData.append('import_type', 'csv');
                    executeImport(formData, this);
                });
            }

            const jsonForm = document.getElementById('import-json-form');
            if (jsonForm) {
                jsonForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    const formData = new FormData(this);
                    formData.append('import_type', 'json');
                    executeImport(formData, this);
                });
            }

            const urlParams = new URLSearchParams(window.location.search);
            const startPage = parseInt(urlParams.get('page')) || 1;
            
            loadItemsAsync(startPage);
        });

        function executeImport(formData, formElement) {
            showAlert('Se importă datele...', 'info');
            
            fetch('api_import.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(result => {
                if (result.success) {
                    formElement.reset();
                    showAlert('Datele au fost importate cu succes!', 'success');
                    loadItemsAsync(1); 
                } else {
                    showAlert('Eroare la import: ' + result.message, 'error');
                }
            })
            .catch(error => {
                showAlert('Eroare critică la comunicarea cu serverul.', 'error');
                console.error(error);
            });
        }

        function showAlert(message, type) {
            const container = document.getElementById('alert-container');
            if (!container) return;
            const className = type === 'success' ? 'alert-success' : (type === 'error' ? 'error' : 'share-bar');
            container.innerHTML = `<div class="${className}" style="margin-bottom:15px; padding:10px; border-radius:4px;">${escapeHtml(message)}</div>`;
        }

        function escapeHtml(text) {
            const map = { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' };
            return String(text || '').replace(/[&<>"']/g, function(m) { return map[m]; });
        }
    </script>
</body>
</html>