// Order page functionality
document.addEventListener('DOMContentLoaded', function() {
    // Redirect to cart if empty
    if (cart.length === 0) {
        alert('Your cart is empty. Please add some products first.');
        window.location.href = 'cart.html';
        return;
    }
    
    loadOrderSummary();
    setupOrderForm();
});

// Load order summary
function loadOrderSummary() {
    const orderItemsContainer = document.getElementById('orderItems');
    const orderSubtotal = document.getElementById('orderSubtotal');
    const orderTotal = document.getElementById('orderTotal');
    
    if (!orderItemsContainer) return;
    
    // Display order items
    orderItemsContainer.innerHTML = '';
    cart.forEach(item => {
        const orderItem = document.createElement('div');
        orderItem.className = 'order-item';
        orderItem.innerHTML = `
            <div>
                <div style="font-weight: bold;">${item.name}</div>
                <div style="color: #666; font-size: 0.9rem;">Qty: ${item.quantity} × $${item.price.toFixed(2)}</div>
            </div>
            <div style="font-weight: bold;">$${(item.price * item.quantity).toFixed(2)}</div>
        `;
        orderItemsContainer.appendChild(orderItem);
    });
    
    // Update totals
    const total = getCartTotal();
    if (orderSubtotal) orderSubtotal.textContent = `$${total.toFixed(2)}`;
    if (orderTotal) orderTotal.textContent = `$${total.toFixed(2)}`;
}

// Setup order form
function setupOrderForm() {
    const form = document.getElementById('checkoutForm');
    if (!form) return;
    
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        if (validateForm()) {
            submitOrder();
        }
    });
}

// Validate form
function validateForm() {
    const requiredFields = ['customerName', 'email', 'phone', 'address', 'city', 'state', 'zipCode'];
    let isValid = true;
    
    requiredFields.forEach(fieldId => {
        const field = document.getElementById(fieldId);
        if (!field.value.trim()) {
            field.style.borderColor = '#dc3545';
            isValid = false;
        } else {
            field.style.borderColor = '#ddd';
        }
    });
    
    // Validate email format
    const email = document.getElementById('email');
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(email.value)) {
        email.style.borderColor = '#dc3545';
        isValid = false;
    }
    
    // Validate phone format (basic)
    const phone = document.getElementById('phone');
    const phoneRegex = /^[\d\s\-\+\(\)]+$/;
    if (!phoneRegex.test(phone.value) || phone.value.length < 10) {
        phone.style.borderColor = '#dc3545';
        isValid = false;
    }
    
    if (!isValid) {
        alert('Please fill in all required fields correctly.');
    }
    
    return isValid;
}

// Submit order
function submitOrder() {
    const formData = new FormData(document.getElementById('checkoutForm'));
    
    // Prepare order data
    const orderData = {
        customer_name: formData.get('customerName'),
        email: formData.get('email'),
        phone: formData.get('phone'),
        address: `${formData.get('address')}, ${formData.get('city')}, ${formData.get('state')} ${formData.get('zipCode')}`,
        total_amount: getCartTotal(),
        items: cart
    };
    
    // Show loading state
    const submitBtn = document.querySelector('.place-order-btn');
    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
    submitBtn.disabled = true;
    
    // Submit to PHP backend
    fetch('admin/process_order.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify(orderData)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showOrderConfirmation(data.order_id);
            clearCart();
        } else {
            throw new Error(data.message || 'Order submission failed');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('There was an error processing your order. Please try again.');
        
        // Restore button
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    });
}

// Show order confirmation
function showOrderConfirmation(orderId) {
    const modal = document.getElementById('confirmationModal');
    const orderIdElement = document.getElementById('orderId');
    
    if (orderIdElement) {
        orderIdElement.textContent = `#${orderId}`;
    }
    
    if (modal) {
        modal.style.display = 'block';
    }
}

// Go to home page
function goToHome() {
    window.location.href = 'index.html';
}

// Close modal when clicking outside
window.onclick = function(event) {
    const modal = document.getElementById('confirmationModal');
    if (event.target === modal) {
        modal.style.display = 'none';
    }
}