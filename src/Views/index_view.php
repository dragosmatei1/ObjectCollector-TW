<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Colecții</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="items-layout">

    <div class="items-topbar">
        <div class="menu">
            <strong>🗂️ ObjectCollector Dashboard</strong>
            <span style="margin: 0 10px;">|</span>
            <a href="stats.php">Statistici global</a>
            <span style="margin: 0 10px;">|</span>
            <a href="logout.php">Logout</a>
        </div>
        
        <h1 style="margin: 15px 0 5px 0; font-size: 24px;">Salut, <?= htmlspecialchars($_SESSION['username']) ?>!</h1>
    </div>

    <div class="items-body">
        
        <aside class="sidebar">
            
            <?php if (isset($_SESSION['username']) && $_SESSION['username'] === 'admin'): ?>
                <div class="sidebar-box" style="background-color: #fff3cd; border-color: #ffeeba;">
                    <div class="sidebar-box-title">⚙️ Administrare Globală</div>
                    <a href="admin.php" style="display: block; text-align: center; padding: 8px; background: #856404; color: white !important; border-radius: 6px; font-size: 13px; font-weight: bold; text-decoration: none;">Deschide Panou Admin</a>
                </div>
            <?php endif; ?>

            <div class="sidebar-box">
                <div class="sidebar-box-title">➕ Colecție Nouă</div>
                <form id="add-collection-form">
                    <input type="text" name="name" placeholder="Nume colecție" required>
                    <textarea name="desc" placeholder="Descriere scurtă colecție..." rows="4"></textarea>
                    <button type="submit">Adaugă Colecție</button>
                </form>
            </div>
            
        </aside>

        <main class="items-main">
            
            <div id="collections-list-container">
                <p class="no-items">Se încarcă colecțiile tale...</p>
            </div>

            <div id="pagination-container" class="pagination" style="margin-top: 25px;"></div>
            
        </main>
        
    </div>
</div>

<script>
    let globalCurrentPage = 1;

    function loadCollectionsAsync(page = 1) {
        globalCurrentPage = page;
        const listContainer = document.getElementById('collections-list-container');
        const paginationContainer = document.getElementById('pagination-container');

        fetch(`api_collections.php?page=${page}`)
            .then(response => {
                if (!response.ok) {
                    return response.text().then(text => { throw new Error(text) });
                }
                return response.json();
            })
            .then(data => {
                listContainer.innerHTML = ''; 
                if (paginationContainer) paginationContainer.innerHTML = '';

                const collections = data.collections || [];
                const currentPage = data.currentPage || 1;
                const totalPages = data.totalPages || 1;

                if (collections.length === 0) {
                    listContainer.innerHTML = '<p class="no-items">Nu ai nicio colecție creată încă. Folosește formularul din stânga pentru a începe!</p>';
                    return;
                }

                let gridHtml = '<div class="items-grid">';
                collections.forEach(col => {
                    const description = col.collectionDescription ? col.collectionDescription : 'Fără descriere oferită.';
                    
                    gridHtml += `
                        <div class="item-card">
                            <div class="item-card-category">📁 COLECȚIE MANAGER</div>
                            
                            <div class="item-card-image" style="background: #edf2f7; font-size: 42px; color: #2c3e50;">
                                📦
                            </div>
                            
                            <div class="item-card-body">
                                <div class="item-card-name">${escapeHtml(col.collectionName)}</div>
                                
                                <div class="item-card-period" style="font-size: 13px; color: #666; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; min-height: 36px; line-height: 1.4;">
                                    ${escapeHtml(description)}
                                </div>
                                
                                <div style="margin-top: auto; display: flex; justify-content: space-between; align-items: center; padding-top: 10px; border-top: 1px solid #f0f0f0;">
                                    <a href="items.php?id=${col.collectionId}" class="item-card-link" style="margin-top: 0; padding-top: 0; text-align: left;">Vezi obiecte →</a>
                                    <a href="#" style="color: #e74c3c; font-size: 13px; font-weight: 600;" onclick="if(confirm('ATENȚIE: Ștergerea acestei colecții va șterge automat și toate obiectele din ea!')) { deleteCollectionAsync(${col.collectionId}); } return false;">Șterge</a>
                                </div>
                            </div>
                        </div>
                    `;
                });
                gridHtml += '</div>';
                listContainer.innerHTML = gridHtml;

                if (totalPages > 1 && paginationContainer) {
                    renderPaginationButtons(currentPage, totalPages);
                }
            })
            .catch(error => {
                listContainer.innerHTML = `
                    <div style="color: #721c24; background-color: #f8d7da; border: 1px solid #f5c6cb; padding: 15px; border-radius: 4px;">
                        <strong>⚠️ Eroare la încărcarea datelor:</strong>
                        <pre style="white-space: pre-wrap; margin-top: 10px; font-family: monospace; font-size: 13px; color: #000;">${escapeHtml(error.message)}</pre>
                    </div>`;
            });
    }

    function renderPaginationButtons(currentPage, totalPages) {
        const container = document.getElementById('pagination-container');
        let html = '';

        if (currentPage > 1) {
            html += `<a href="#" class="btn-export" onclick="loadCollectionsAsync(${currentPage - 1}); return false;">« Înapoi</a>`;
        }

        html += `<span style="margin: 0 15px; font-size: 14px;">Pagina ${currentPage} din ${totalPages}</span>`;

        if (currentPage < totalPages) {
            html += `<a href="#" class="btn-export" onclick="loadCollectionsAsync(${currentPage + 1}); return false;">Înainte »</a>`;
        }

        container.innerHTML = html;
    }

    const addForm = document.getElementById('add-collection-form');
    if (addForm) {
        addForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);

            fetch('api_collections.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(result => {
                if (result.success) {
                    addForm.reset();
                    loadCollectionsAsync(1);
                } else {
                    alert('Eroare: ' + result.message);
                }
            })
            .catch(error => console.error('Eroare la adăugare:', error));
        });
    }

    function deleteCollectionAsync(collectionId) {
        fetch(`api_delete_collection.php?id=${collectionId}`)
            .then(response => response.json())
            .then(result => {
                if (result.success) {
                    loadCollectionsAsync(globalCurrentPage); 
                } else {
                    alert('Eroare la ștergerea colecției: ' + (result.message || 'Eroare necunoscută'));
                }
            })
            .catch(error => console.error('Eroare la ștergere:', error));
    }

    function escapeHtml(text) {
        const map = { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' };
        return String(text || '').replace(/[&<>"']/g, function(m) { return map[m]; });
    }

    document.addEventListener('DOMContentLoaded', function() {
        loadCollectionsAsync(1);
    });
</script>
</body>
</html>