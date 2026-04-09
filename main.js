// main.js - JavaScript functions

// Format number to Indonesian currency
function formatCurrency(amount) {
    return 'Rp ' + amount.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
}

// Calculate order total
function calculateOrderTotal() {
    let subtotal = 0;
    
    // Calculate from all quantity inputs
    document.querySelectorAll('.quantity-input').forEach(input => {
        const quantity = parseInt(input.value) || 0;
        const price = parseFloat(input.dataset.price) || 0;
        subtotal += quantity * price;
    });
    
    const shipping = 15000; // Default shipping cost
    const total = subtotal + shipping;
    
    // Update display
    document.getElementById('subtotal').textContent = formatCurrency(subtotal);
    document.getElementById('shipping').textContent = formatCurrency(shipping);
    document.getElementById('total').textContent = formatCurrency(total);
    
    return total;
}

// Validate phone number
function validatePhone(phone) {
    const regex = /^08[0-9]{9,12}$/;
    return regex.test(phone);
}

// Show notification
function showNotification(message, type = 'success') {
    const alert = document.createElement('div');
    alert.className = `alert alert-${type} alert-dismissible fade show`;
    alert.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    document.body.prepend(alert);
    
    // Auto remove after 5 seconds
    setTimeout(() => {
        alert.remove();
    }, 5000);
}

// Initialize when page loads
document.addEventListener('DOMContentLoaded', function() {
    // Auto-calculate order total
    document.querySelectorAll('.quantity-input').forEach(input => {
        input.addEventListener('change', calculateOrderTotal);
        input.addEventListener('input', calculateOrderTotal);
    });
    
    // Phone number validation
    const phoneInput = document.querySelector('input[type="tel"]');
    if (phoneInput) {
        phoneInput.addEventListener('blur', function() {
            if (!validatePhone(this.value)) {
                this.classList.add('is-invalid');
                showNotification('Nomor WhatsApp harus diawali 08 dan 10-13 digit', 'danger');
            } else {
                this.classList.remove('is-invalid');
            }
        });
    }
});