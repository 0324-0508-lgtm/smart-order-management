// Smart OMS — app.js

// Auto-dismiss alerts after 4 seconds
document.querySelectorAll('.alert-float').forEach(el => {
    setTimeout(() => {
        const bsAlert = bootstrap.Alert.getOrCreateInstance(el);
        bsAlert.close();
    }, 4000);
});

// Populate edit modal for customers
document.querySelectorAll('[data-edit-customer]').forEach(btn => {
    btn.addEventListener('click', () => {
        const d = btn.dataset;
        document.getElementById('edit_id').value      = d.editId;
        document.getElementById('edit_name').value    = d.editName;
        document.getElementById('edit_contact').value = d.editContact;
        document.getElementById('edit_address').value = d.editAddress;
    });
});

// Confirm delete
document.querySelectorAll('[data-confirm-delete]').forEach(link => {
    link.addEventListener('click', e => {
        if (!confirm('Are you sure you want to delete this record?')) {
            e.preventDefault();
        }
    });
});
