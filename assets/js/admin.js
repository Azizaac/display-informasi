// Common Admin Functions
function showAlert(containerId, message, type) {
    console.log('showAlert called:', containerId, message, type);
    const container = document.getElementById(containerId);
    if (!container) {
        console.error('Container not found:', containerId);
        // Try to create container if it doesn't exist
        const parent = document.querySelector('.content-header')?.nextElementSibling || document.body;
        const newContainer = document.createElement('div');
        newContainer.id = containerId;
        newContainer.style.marginBottom = '20px';
        parent.insertBefore(newContainer, parent.firstChild);
        container = newContainer;
    }
    const alertClass = type === 'success' ? 'alert-success' : 'alert-error';
    const alertHtml = `<div class="alert ${alertClass}" style="display: block;">${message}</div>`;
    container.innerHTML = alertHtml;
    console.log('Alert displayed in container:', containerId);
    
    // Scroll to alert if needed
    container.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    
    setTimeout(() => {
        if (container) {
            container.innerHTML = '';
        }
    }, 5000);
}

// Close modal when clicking outside
window.onclick = function(event) {
    const modals = document.querySelectorAll('.modal');
    modals.forEach(modal => {
        if (event.target == modal) {
            modal.style.display = 'none';
        }
    });
}

// Helper function to handle API errors
function handleApiError(error, containerId) {
    console.error('API Error:', error);
    const errorMessage = error.message || 'Terjadi kesalahan saat memproses permintaan';
    showAlert(containerId || 'formAlert', errorMessage, 'error');
}

// Initialize checkbox styling
document.addEventListener('DOMContentLoaded', function() {
    // Update checkbox labels when checkbox state changes
    const checkboxes = document.querySelectorAll('input[type="checkbox"]');
    checkboxes.forEach(checkbox => {
        const label = checkbox.closest('label[style*="display: flex"]');
        if (label) {
            // Set initial state
            if (checkbox.checked) {
                label.classList.add('checked');
            }
            
            // Update on change
            checkbox.addEventListener('change', function() {
                if (this.checked) {
                    label.classList.add('checked');
                } else {
                    label.classList.remove('checked');
                }
            });
        }
    });
});
