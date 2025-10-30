/**
 * Admin Panel JavaScript
 */

// Confirm delete actions
function confirmDelete(message, url) {
    if (confirm(message || 'Are you sure you want to delete this item?')) {
        window.location.href = url;
    }
}

// Toggle status
function toggleStatus(type, id, currentStatus) {
    const newStatus = currentStatus === 'active' ? 'inactive' : 'active';
    
    if (confirm(`Are you sure you want to ${newStatus === 'active' ? 'activate' : 'deactivate'} this ${type}?`)) {
        fetch(`${SITE_URL}/admin/api/${type}.php`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                action: 'toggle_status',
                id: id,
                status: newStatus
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showAlert('Status updated successfully', 'success');
                setTimeout(() => location.reload(), 1000);
            } else {
                showAlert(data.message || 'Failed to update status', 'danger');
            }
        })
        .catch(error => {
            showAlert('An error occurred', 'danger');
            console.error('Error:', error);
        });
    }
}

// Preview image before upload
function previewProductImage(input, previewId) {
    const preview = document.getElementById(previewId);
    
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        
        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.style.display = 'block';
        };
        
        reader.readAsDataURL(input.files[0]);
    }
}

// Handle multiple screenshot uploads
let screenshotCount = 0;

function addScreenshotField() {
    screenshotCount++;
    const container = document.getElementById('screenshot-container');
    
    const field = document.createElement('div');
    field.className = 'form-group';
    field.innerHTML = `
        <div style="display: flex; gap: 0.5rem; align-items: end;">
            <div style="flex: 1;">
                <label class="form-label">Screenshot ${screenshotCount + 1}</label>
                <input type="file" name="screenshots[]" class="form-control" accept="image/*">
            </div>
            <button type="button" class="btn btn-danger" onclick="this.parentElement.parentElement.remove()">
                <i class="fas fa-trash"></i>
            </button>
        </div>
    `;
    
    container.appendChild(field);
}

// Format price input
function formatPriceInput(input) {
    let value = input.value.replace(/[^0-9.]/g, '');
    const parts = value.split('.');
    
    if (parts.length > 2) {
        value = parts[0] + '.' + parts.slice(1).join('');
    }
    
    if (parts[1] && parts[1].length > 2) {
        value = parts[0] + '.' + parts[1].substring(0, 2);
    }
    
    input.value = value;
}

// Auto-generate slug from title
function generateSlug(titleInput, slugInput) {
    titleInput.addEventListener('input', function() {
        if (!slugInput.dataset.manual) {
            const slug = this.value
                .toLowerCase()
                .trim()
                .replace(/[^a-z0-9\s-]/g, '')
                .replace(/\s+/g, '-')
                .replace(/-+/g, '-');
            
            slugInput.value = slug;
        }
    });
    
    slugInput.addEventListener('input', function() {
        this.dataset.manual = 'true';
    });
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', () => {
    // Price inputs
    const priceInputs = document.querySelectorAll('input[type="number"][step="0.01"]');
    priceInputs.forEach(input => {
        input.addEventListener('input', () => formatPriceInput(input));
    });
    
    // Slug generation
    const titleInput = document.getElementById('product-title');
    const slugInput = document.getElementById('product-slug');
    
    if (titleInput && slugInput) {
        generateSlug(titleInput, slugInput);
    }
    
    // Data tables sorting
    const tables = document.querySelectorAll('.data-table');
    tables.forEach(table => {
        const headers = table.querySelectorAll('th[data-sortable]');
        
        headers.forEach(header => {
            header.style.cursor = 'pointer';
            header.innerHTML += ' <i class="fas fa-sort" style="font-size: 0.75rem; opacity: 0.5;"></i>';
            
            header.addEventListener('click', () => {
                // Simple client-side sorting would go here
                // For production, implement server-side sorting
                console.log('Sort by:', header.textContent);
            });
        });
    });
});

// Chart.js initialization (if using charts)
function initializeCharts() {
    // Sales chart
    const salesCtx = document.getElementById('salesChart');
    if (salesCtx) {
        // Initialize Chart.js here
        console.log('Initialize sales chart');
    }
    
    // Revenue chart
    const revenueCtx = document.getElementById('revenueChart');
    if (revenueCtx) {
        // Initialize Chart.js here
        console.log('Initialize revenue chart');
    }
}

// Export data
function exportData(type, format) {
    const url = `${SITE_URL}/admin/export.php?type=${type}&format=${format}`;
    window.open(url, '_blank');
}

// Bulk actions
function handleBulkAction() {
    const action = document.getElementById('bulk-action').value;
    const checkboxes = document.querySelectorAll('.item-checkbox:checked');
    
    if (checkboxes.length === 0) {
        showAlert('Please select items first', 'warning');
        return;
    }
    
    if (!action) {
        showAlert('Please select an action', 'warning');
        return;
    }
    
    const ids = Array.from(checkboxes).map(cb => cb.value);
    
    if (confirm(`Are you sure you want to ${action} ${ids.length} item(s)?`)) {
        // Perform bulk action
        console.log('Bulk action:', action, 'IDs:', ids);
    }
}

// Select all checkboxes
function toggleSelectAll(checkbox) {
    const checkboxes = document.querySelectorAll('.item-checkbox');
    checkboxes.forEach(cb => {
        cb.checked = checkbox.checked;
    });
}

// Live search/filter
function filterTable(input, tableId) {
    const filter = input.value.toLowerCase();
    const table = document.getElementById(tableId);
    const rows = table.querySelectorAll('tbody tr');
    
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(filter) ? '' : 'none';
    });
}

// Window functions for global access
window.confirmDelete = confirmDelete;
window.toggleStatus = toggleStatus;
window.previewProductImage = previewProductImage;
window.addScreenshotField = addScreenshotField;
window.exportData = exportData;
window.handleBulkAction = handleBulkAction;
window.toggleSelectAll = toggleSelectAll;
window.filterTable = filterTable;

