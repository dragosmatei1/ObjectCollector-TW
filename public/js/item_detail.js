document.addEventListener('DOMContentLoaded', function() {
    const btnDelete = document.querySelector('.btn-delete-item');
    if (btnDelete) {
        btnDelete.addEventListener('click', function(e) {
            if (!confirm('ATENȚIE: Obiectul va fi șters definitiv! Ești sigur?')) {
                e.preventDefault();
            }
        });
    }
});