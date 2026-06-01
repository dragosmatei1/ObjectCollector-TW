let globalCurrentPage = 1;

function loadCollectionsAsync(page = 1) {
    globalCurrentPage = page;
    const listContainer = document.getElementById('collections-list-container');
    const paginationContainer = document.getElementById('pagination-container');

    fetch(`api.php?action=collections&page=${page}`)
        .then(response => {
            if (!response.ok) return response.text().then(text => { throw new Error(text) });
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
                        <div class="item-card-category">📁 MANAGER COLECȚIE </div>
                        <div class="item-card-image" style="background: #edf2f7; font-size: 42px; color: #2c3e50;">📦</div>
                        <div class="item-card-body">
                            <div class="item-card-name">${escapeHtml(col.collectionName)}</div>
                            <div class="item-card-period">${escapeHtml(description)}</div>
                            
                            <div style="margin-top: auto; display: flex; justify-content: space-between; align-items: center; padding-top: 10px; border-top: 1px solid #f0f0f0;">
                                <a href="items.php?id=${col.collectionId}" class="item-card-link" style="margin-top: 0; padding-top: 0; text-align: left;">Vezi obiecte →</a>
                                
                                <a href="#" class="btn-delete" data-id="${col.collectionId}" style="color: #e74c3c; font-size: 13px; font-weight: 600;">Șterge</a>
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
            console.error(error);
        });
}

function renderPaginationButtons(currentPage, totalPages) {
    const container = document.getElementById('pagination-container');
    let html = '';

    if (currentPage > 1) {
        html += `<a href="#" class="btn-page btn-export" data-page="${currentPage - 1}">« Înapoi</a>`;
    }
    html += `<span style="margin: 0 15px; font-size: 14px;">Pagina ${currentPage} din ${totalPages}</span>`;
    if (currentPage < totalPages) {
        html += `<a href="#" class="btn-page btn-export" data-page="${currentPage + 1}">Înainte »</a>`;
    }

    container.innerHTML = html;
}

function deleteCollectionAsync(collectionId) {
    fetch(`api.php?action=collections&id=${collectionId}`, {
        method: 'DELETE'
    })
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

    const addForm = document.getElementById('add-collection-form');
    if (addForm) {
        addForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);

            fetch('api.php?action=collections', {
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

    document.getElementById('collections-list-container').addEventListener('click', function(e) {
        if (e.target.classList.contains('btn-delete')) {
            e.preventDefault();
            const colId = e.target.getAttribute('data-id');
            if(confirm('ATENȚIE: Ștergerea acestei colecții va șterge automat și toate obiectele din ea!')) {
                deleteCollectionAsync(colId);
            }
        }
    });

    document.getElementById('pagination-container').addEventListener('click', function(e) {
        if (e.target.classList.contains('btn-page')) {
            e.preventDefault();
            const targetPage = parseInt(e.target.getAttribute('data-page'));
            loadCollectionsAsync(targetPage);
        }
    });
});