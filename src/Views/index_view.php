<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Index</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Salut, <?= htmlspecialchars($_SESSION['username']) ?>!</h1>
    
    <?php if (isset($_SESSION['username']) && $_SESSION['username'] === 'admin'): ?>
        <div class="sidebar-box" style="margin-top: 16px; background-color: #fff3cd;">
            <div class="sidebar-box-title">⚙️ Administrare</div>
            <a href="admin.php" style="display: block; margin-top: 5px; text-decoration: none; color: #856404; font-weight: bold;">Deschide Panou Global</a>
        </div>
    <?php endif; ?>

    <div class="menu-simple">
        <a href="stats.php">Statistici</a>
        <span style="margin: 0 10px;">|</span>
        <a href="logout.php">Logout</a>
    </div>

    <h3>Creează o colecție nouă</h3>
    <form id="add-collection-form">
        <input type="text" name="name" placeholder="Nume colecție" required>
        <input type="text" name="desc" placeholder="Descriere">
        <button type="submit">Adaugă</button>
    </form>

    <hr>
    <h3>Colecțiile tale</h3>
    <ul id="collections-list">
        <li>Se încarcă colecțiile...</li>
    </ul>

    <div id="pagination-container" class="pagination" style="margin: 20px 0; text-align: center;"></div>

    <script>
    let globalCurrentPage = 1;

    function loadCollectionsAsync(page = 1) {
        globalCurrentPage = page;
        const listContainer = document.getElementById('collections-list');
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
                paginationContainer.innerHTML = '';

                const collections = data.collections || [];
                const currentPage = data.currentPage || 1;
                const totalPages = data.totalPages || 1;

                if (collections.length === 0) {
                    listContainer.innerHTML = '<li>Nu ai nicio colecție creată încă.</li>';
                    return;
                }

                collections.forEach(col => {
                    const description = col.collectionDescription ? col.collectionDescription : 'Fără descriere';
                    listContainer.innerHTML += `
                        <li>
                            <strong>${escapeHtml(col.collectionName)}</strong>
                            <p style="font-size: 0.9em; color: #666; margin: 5px 0;">
                                ${escapeHtml(description)}
                            </p>
                            <a href="items.php?id=${col.collectionId}">Vezi obiecte</a>
                            <a href="#" style="color: #e74c3c; margin-left: 10px;" onclick="if(confirm('ATENȚIE: Ștergerea acestei colecții va șterge și toate obiectele din ea!')) { deleteCollectionAsync(${col.collectionId}); } return false;">Șterge</a>
                        </li>
                    `;
                });

                if (totalPages > 1) {
                    renderPaginationButtons(currentPage, totalPages);
                }
            })
            .catch(error => {
                listContainer.innerHTML = `
                    <li style="color: #721c24; background-color: #f8d7da; border: 1px solid #f5c6cb; padding: 15px; border-radius: 4px; list-style-type: none;">
                        <strong>⚠️ Eroare la încărcarea datelor:</strong>
                        <pre style="white-space: pre-wrap; margin-top: 10px; font-family: monospace; font-size: 13px; color: #000;">${escapeHtml(error.message)}</pre>
                    </li>`;
            });
    }

    function renderPaginationButtons(currentPage, totalPages) {
        const container = document.getElementById('pagination-container');
        let html = '';

        if (currentPage > 1) {
            html += `<a href="#" class="btn-export" onclick="loadCollectionsAsync(${currentPage - 1}); return false;">« Înapoi</a>`;
        }

        html += `<span style="margin: 0 15px;">Pagina ${currentPage} din ${totalPages}</span>`;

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
        return String(text).replace(/[&<>"']/g, function(m) { return map[m]; });
    }

    document.addEventListener('DOMContentLoaded', function() {
        loadCollectionsAsync(1);
    });
    </script>
</body>
</html>