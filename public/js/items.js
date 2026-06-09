let globalCurrentPage = 1;
let currentCollectionId = null;

function toggleSharingAsync(targetStatus) {
    const formData = new FormData();
    formData.append('action', 'toggle_sharing');
    formData.append('collectionId', currentCollectionId);
    formData.append('isShared', targetStatus);

    fetch('api.php?action=items', {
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

function copyShareLink(btnElement) {
    const linkText = document.getElementById('share-link-url').innerText;
    const originalText = btnElement.innerText;
    const originalBg = btnElement.style.backgroundColor;

    try {
        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(linkText);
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
                <button class="btn-copy-link badge" style="background-color: #007bff; color: white; border: none; cursor: pointer; padding: 4px 8px; border-radius: 4px; margin-left: 5px;">Copiază Link</button>
                <button class="btn-toggle-share badge badge-green" data-status="0" style="border:none; cursor:pointer;">Publică</button>
            </div>`;
    } else {
        container.innerHTML = `
            <div class="share-bar">
                <strong>Colecție privată.</strong>
                <button class="btn-toggle-share badge badge-red" data-status="1" style="border:none; cursor:pointer;">Privată</button>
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

    fetch(`api.php?action=items&${formData.toString()}`)
        .then(response => {
            if (response.status === 401) {
                window.location.href = 'login.php';
                throw new Error('Redirecting to login...');
            }
            if (response.status === 403) {
                window.location.href = 'index.php';
                throw new Error('Redirecting to index...');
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
                        <strong>⚠️ Eroare internă PHP:</strong>
                        <pre style="white-space: pre-wrap; margin-top: 10px; font-family: monospace; font-size: 13px;">${escapeHtml(rawText)}</pre>
                    </div>`;
            }
        })
        .catch(error => {
            gridContainer.innerHTML = `<div class="error" style="color:red; padding:10px;">Eroare: ${escapeHtml(error.message)}</div>`;
        });
}

function renderPagination(currentPage, totalPages) {
    const container = document.getElementById('pagination-container');
    if (!container) return;
    
    let html = '';
    if (currentPage > 1) {
        html += `<a href="#" class="btn-page btn-export" data-page="${currentPage - 1}">« Înapoi</a>`;
    }
    
    html += `<span style="margin: 0 15px;">Pagina ${currentPage} din ${totalPages}</span>`;
    
    if (currentPage < totalPages) {
        html += `<a href="#" class="btn-page btn-export" data-page="${currentPage + 1}">Înainte »</a>`;
    }
    container.innerHTML = html;
}

function executeImport(formData, formElement) {
    showAlert('Se importă datele...', 'info');
    fetch('api.php?action=import', {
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

document.addEventListener('DOMContentLoaded', function() {
    
    const layoutContainer = document.getElementById('main-layout-container');
    if (layoutContainer) {
        currentCollectionId = parseInt(layoutContainer.getAttribute('data-collection-id'));
    }

    const sharingContainer = document.getElementById('sharing-status-container');
    if (sharingContainer) {
        sharingContainer.addEventListener('click', function(e) {
            if (e.target.classList.contains('btn-toggle-share')) {
                const targetStatus = e.target.getAttribute('data-status');
                toggleSharingAsync(targetStatus);
            }
            if (e.target.classList.contains('btn-copy-link')) {
                copyShareLink(e.target);
            }
        });
    }

    const paginationContainer = document.getElementById('pagination-container');
    if (paginationContainer) {
        paginationContainer.addEventListener('click', function(e) {
            if (e.target.classList.contains('btn-page')) {
                e.preventDefault();
                const targetPage = parseInt(e.target.getAttribute('data-page'));
                loadItemsAsync(targetPage);
            }
        });
    }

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

            fetch('api.php?action=items', {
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
    
    if (currentCollectionId) {
        loadItemsAsync(startPage);
    }
});