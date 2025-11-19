// Sample products data (in real app, this would come from database)
const products = [
    {
        id: 1,
        name: "Premium Solar Panel 400W",
        price: 299.99,
        description: "High-efficiency monocrystalline solar panel with 25-year warranty",
        image: "solar-panel"
    },
    {
        id: 2,
        name: "Solar Battery 100Ah LiFePO4",
        price: 599.99,
        description: "Long-lasting lithium iron phosphate battery for energy storage",
        image: "battery"
    },
    {
        id: 3,
        name: "Pure Sine Wave Inverter 2000W",
        price: 399.99,
        description: "Convert DC to AC power with pure sine wave output",
        image: "inverter"
    },
    {
        id: 4,
        name: "Solar Charge Controller MPPT 60A",
        price: 149.99,
        description: "Maximum Power Point Tracking charge controller for optimal efficiency",
        image: "controller"
    },
    {
        id: 5,
        name: "Flexible Solar Panel 100W",
        price: 199.99,
        description: "Bendable solar panel perfect for RVs and boats",
        image: "flexible-panel"
    },
    {
        id: 6,
        name: "Solar Monitoring System",
        price: 89.99,
        description: "Real-time monitoring of your solar system performance",
        image: "monitor"
    }
];

// Cart functionality
let cart = JSON.parse(localStorage.getItem('solarCart')) || [];

// Initialize the page
document.addEventListener('DOMContentLoaded', function() {
    loadProducts();
    updateCartCount();
});

// Load products on home page
function loadProducts() {
    const productsGrid = document.getElementById('productsGrid');
    if (!productsGrid) return;

    productsGrid.innerHTML = '';
    
    products.forEach(product => {
        const productCard = createProductCard(product);
        productsGrid.appendChild(productCard);
    });
}

// Create product card element
function createProductCard(product) {
    const card = document.createElement('div');
    card.className = 'product-card';
    
    // Get icon based on product type
    const icon = getProductIcon(product.image);
    
    card.innerHTML = `
        <div class="product-image">
            <i class="fas ${icon}"></i>
        </div>
        <div class="product-info">
            <div class="product-name">${product.name}</div>
            <div class="product-description">${product.description}</div>
            <div class="product-price">$${product.price.toFixed(2)}</div>
            <button class="add-to-cart-btn" onclick="addToCart(${product.id})">
                <i class="fas fa-cart-plus"></i> Add to Cart
            </button>
        </div>
    `;
    
    return card;
}

// Get appropriate icon for product
function getProductIcon(imageType) {
    const icons = {
        'solar-panel': 'fa-solar-panel',
        'battery': 'fa-battery-full',
        'inverter': 'fa-microchip',
        'controller': 'fa-sliders-h',
        'flexible-panel': 'fa-solar-panel',
        'monitor': 'fa-desktop'
    };
    return icons[imageType] || 'fa-solar-panel';
}

// Add product to cart
function addToCart(productId) {
    const product = products.find(p => p.id === productId);
    if (!product) return;

    const existingItem = cart.find(item => item.id === productId);
    
    if (existingItem) {
        existingItem.quantity += 1;
    } else {
        cart.push({
            id: product.id,
            name: product.name,
            price: product.price,
            image: product.image,
            quantity: 1
        });
    }
    
    saveCart();
    updateCartCount();
    showAddToCartMessage(product.name);
}

// Save cart to localStorage
function saveCart() {
    localStorage.setItem('solarCart', JSON.stringify(cart));
}

// Update cart count in header
function updateCartCount() {
    const cartCount = document.getElementById('cartCount');
    if (cartCount) {
        const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
        cartCount.textContent = totalItems;
    }
}

// Show add to cart confirmation
function showAddToCartMessage(productName) {
    // Create temporary notification
    const notification = document.createElement('div');
    notification.style.cssText = `
        position: fixed;
        top: 100px;
        right: 20px;
        background: linear-gradient(45deg, #4a7c59, #2d5016);
        color: white;
        padding: 15px 20px;
        border-radius: 8px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        z-index: 1000;
        animation: slideIn 0.3s ease;
    `;
    notification.innerHTML = `
        <i class="fas fa-check-circle"></i> 
        ${productName} added to cart!
    `;
    
    document.body.appendChild(notification);
    
    // Remove notification after 3 seconds
    setTimeout(() => {
        notification.remove();
    }, 3000);
}

// Smooth scroll to products section
function scrollToProducts() {
    const productsSection = document.getElementById('products');
    if (productsSection) {
        productsSection.scrollIntoView({ behavior: 'smooth' });
    }
}

// Get cart items (used by other pages)
function getCartItems() {
    return cart;
}

// Get cart total
function getCartTotal() {
    return cart.reduce((total, item) => total + (item.price * item.quantity), 0);
}

// Clear cart
function clearCart() {
    cart = [];
    saveCart();
    updateCartCount();
}

// CSS animation for notifications
const style = document.createElement('style');
style.textContent = `
    @keyframes slideIn {
        from {
            transform: translateX(100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
`;
document.head.appendChild(style);