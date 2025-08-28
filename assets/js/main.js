// ShopEase E-commerce JavaScript

document.addEventListener('DOMContentLoaded', function() {
    // Initialize all components
    initCartOperations();
    initWishlistOperations();
    initSearchSuggestions();
    initProductImageZoom();
    initFormValidation();
    initSmoothScrolling();
    initLoadingStates();
});

// Cart Operations
function initCartOperations() {
    // Add to cart buttons
    document.querySelectorAll('.add-to-cart').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const productId = this.dataset.productId;
            addToCart(productId);
        });
    });
}

function addToCart(productId, quantity = 1) {
    // Show loading state
    const button = document.querySelector(`[data-product-id="${productId}"]`);
    const originalText = button.innerHTML;
    button.innerHTML = '<span class="loading"></span> Adding...';
    button.disabled = true;

    // Send AJAX request
    fetch('ajax/cart.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `action=add&product_id=${productId}&quantity=${quantity}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Update cart count
            updateCartCount(data.cart_count);
            
            // Show success message
            showNotification('Product added to cart successfully!', 'success');
            
            // Update button text temporarily
            button.innerHTML = '<i class="fas fa-check me-1"></i>Added!';
            setTimeout(() => {
                button.innerHTML = originalText;
                button.disabled = false;
            }, 2000);
        } else {
            // Check if login is required
            if (data.message && data.message.includes('login')) {
                // Redirect directly to login page
                window.location.href = 'login.php?redirect=' + encodeURIComponent(window.location.href);
            } else {
                showNotification(data.message || 'Error adding product to cart', 'error');
                button.innerHTML = originalText;
                button.disabled = false;
            }
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('Error adding product to cart', 'error');
        button.innerHTML = originalText;
        button.disabled = false;
    });
}

function updateCartCount(count) {
    const cartBadge = document.querySelector('.navbar-nav .nav-link[href="cart.php"] .badge');
    if (cartBadge) {
        if (count > 0) {
            cartBadge.textContent = count;
            cartBadge.style.display = 'inline';
        } else {
            cartBadge.style.display = 'none';
        }
    }
}

// Wishlist Operations
function initWishlistOperations() {
    // Add to wishlist buttons
    document.querySelectorAll('.add-to-wishlist').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const productId = this.dataset.productId;
            toggleWishlist(productId, this);
        });
    });
}

function toggleWishlist(productId, button) {
    // Show loading state
    const originalText = button.innerHTML;
    button.innerHTML = '<span class="loading"></span>';
    button.disabled = true;

    // Send AJAX request
    fetch('ajax/wishlist.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `action=toggle&product_id=${productId}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Update wishlist count
            updateWishlistCount(data.wishlist_count);
            
            // Update button text
            if (data.in_wishlist) {
                button.innerHTML = '<i class="fas fa-heart me-1"></i>Remove from Wishlist';
                button.classList.remove('btn-outline-danger');
                button.classList.add('btn-danger');
            } else {
                button.innerHTML = '<i class="fas fa-heart me-1"></i>Add to Wishlist';
                button.classList.remove('btn-danger');
                button.classList.add('btn-outline-danger');
            }
            
            showNotification(data.message, 'success');
        } else {
            // Check if login is required
            if (data.message && data.message.includes('login')) {
                // Redirect directly to login page
                window.location.href = 'login.php?redirect=' + encodeURIComponent(window.location.href);
            } else {
                showNotification(data.message || 'Error updating wishlist', 'error');
                button.innerHTML = originalText;
            }
            button.disabled = false;
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('Error updating wishlist', 'error');
        button.innerHTML = originalText;
        button.disabled = false;
    });
}

function updateWishlistCount(count) {
    const wishlistBadge = document.querySelector('.navbar-nav .nav-link[href="wishlist.php"] .badge');
    if (wishlistBadge) {
        if (count > 0) {
            wishlistBadge.textContent = count;
            wishlistBadge.style.display = 'inline';
        } else {
            wishlistBadge.style.display = 'none';
        }
    }
}

// Search Suggestions
function initSearchSuggestions() {
    const searchInput = document.querySelector('input[name="search"]');
    if (!searchInput) return;

    let searchTimeout;
    const suggestionsContainer = document.createElement('div');
    suggestionsContainer.className = 'search-suggestions';
    suggestionsContainer.style.cssText = `
        position: absolute;
        top: 100%;
        left: 0;
        right: 0;
        background: white;
        border: 1px solid #ddd;
        border-top: none;
        border-radius: 0 0 4px 4px;
        max-height: 200px;
        overflow-y: auto;
        z-index: 1000;
        display: none;
    `;

    searchInput.parentElement.style.position = 'relative';
    searchInput.parentElement.appendChild(suggestionsContainer);

    searchInput.addEventListener('input', function() {
        clearTimeout(searchTimeout);
        const query = this.value.trim();
        
        if (query.length < 2) {
            suggestionsContainer.style.display = 'none';
            return;
        }

        searchTimeout = setTimeout(() => {
            fetchSearchSuggestions(query, suggestionsContainer);
        }, 300);
    });

    // Hide suggestions when clicking outside
    document.addEventListener('click', function(e) {
        if (!searchInput.contains(e.target) && !suggestionsContainer.contains(e.target)) {
            suggestionsContainer.style.display = 'none';
        }
    });
}

function fetchSearchSuggestions(query, container) {
    fetch(`ajax/search.php?q=${encodeURIComponent(query)}`)
        .then(response => response.json())
        .then(data => {
            if (data.suggestions && data.suggestions.length > 0) {
                container.innerHTML = data.suggestions.map(item => 
                    `<div class="suggestion-item p-2 border-bottom" style="cursor: pointer;">
                        <i class="fas fa-search me-2 text-muted"></i>${item.name}
                    </div>`
                ).join('');
                
                container.style.display = 'block';
                
                // Add click handlers
                container.querySelectorAll('.suggestion-item').forEach((item, index) => {
                    item.addEventListener('click', () => {
                        document.querySelector('input[name="search"]').value = data.suggestions[index].name;
                        container.style.display = 'none';
                        document.querySelector('form[action="products.php"]').submit();
                    });
                });
            } else {
                container.style.display = 'none';
            }
        })
        .catch(error => {
            console.error('Error fetching suggestions:', error);
        });
}

// Product Image Zoom
function initProductImageZoom() {
    const productImages = document.querySelectorAll('.product-image-container img');
    
    productImages.forEach(img => {
        img.addEventListener('mouseenter', function() {
            this.style.transform = 'scale(1.1)';
        });
        
        img.addEventListener('mouseleave', function() {
            this.style.transform = 'scale(1)';
        });
    });
}

// Form Validation
function initFormValidation() {
    const forms = document.querySelectorAll('form[novalidate]');
    
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            if (!validateForm(this)) {
                e.preventDefault();
            }
        });
    });
}

function validateForm(form) {
    let isValid = true;
    const requiredFields = form.querySelectorAll('[required]');
    
    requiredFields.forEach(field => {
        if (!field.value.trim()) {
            showFieldError(field, 'This field is required');
            isValid = false;
        } else {
            clearFieldError(field);
        }
    });
    
    // Email validation
    const emailFields = form.querySelectorAll('input[type="email"]');
    emailFields.forEach(field => {
        if (field.value && !isValidEmail(field.value)) {
            showFieldError(field, 'Please enter a valid email address');
            isValid = false;
        }
    });
    
    // Password confirmation validation
    const passwordField = form.querySelector('input[name="password"]');
    const confirmPasswordField = form.querySelector('input[name="confirm_password"]');
    
    if (passwordField && confirmPasswordField) {
        if (passwordField.value !== confirmPasswordField.value) {
            showFieldError(confirmPasswordField, 'Passwords do not match');
            isValid = false;
        }
    }
    
    return isValid;
}

function showFieldError(field, message) {
    clearFieldError(field);
    
    field.classList.add('is-invalid');
    
    const errorDiv = document.createElement('div');
    errorDiv.className = 'invalid-feedback';
    errorDiv.textContent = message;
    
    field.parentNode.appendChild(errorDiv);
}

function clearFieldError(field) {
    field.classList.remove('is-invalid');
    
    const errorDiv = field.parentNode.querySelector('.invalid-feedback');
    if (errorDiv) {
        errorDiv.remove();
    }
}

function isValidEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

// Smooth Scrolling
function initSmoothScrolling() {
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
}

// Loading States
function initLoadingStates() {
    // Add loading state to all buttons on click, except login/register forms
    document.querySelectorAll('button[type="submit"]').forEach(button => {
        button.addEventListener('click', function() {
            // Skip loading state for login, registration, checkout, search, cart, and product forms
            if (this.form && (this.form.id === 'loginForm' || this.form.id === 'registerForm' || this.form.id === 'checkoutForm' || this.form.id === 'searchForm' || 
                this.form.id === 'updateCartForm' || this.form.id === 'removeItemForm' || this.form.id === 'clearCartForm' || 
                this.form.id === 'addToCartForm' || this.form.id === 'addReviewForm' ||
                this.form.action.includes('login.php') || this.form.action.includes('register.php') || this.form.action.includes('checkout.php') || this.form.action.includes('products.php'))) {
                return;
            }
            
            if (this.form && this.form.checkValidity()) {
                this.innerHTML = '<span class="loading"></span> Processing...';
                this.disabled = true;
            }
        });
    });
}

// Notification System
function showNotification(message, type = 'info') {
    // Remove existing notifications
    const existingNotifications = document.querySelectorAll('.notification');
    existingNotifications.forEach(notification => notification.remove());
    
    // Create notification element
    const notification = document.createElement('div');
    notification.className = `notification alert alert-${type === 'error' ? 'danger' : type} alert-dismissible fade show`;
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 9999;
        min-width: 300px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    `;
    
    notification.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    document.body.appendChild(notification);
    
    // Auto remove after 5 seconds
    setTimeout(() => {
        if (notification.parentNode) {
            notification.remove();
        }
    }, 5000);
}

// Quantity Input Handlers
function updateQuantity(input, productId) {
    const quantity = parseInt(input.value);
    if (quantity < 1) {
        input.value = 1;
        return;
    }
    
    // Update cart via AJAX
    fetch('ajax/cart.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `action=update&product_id=${productId}&quantity=${quantity}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            updateCartCount(data.cart_count);
            updateCartTotal(data.cart_total);
        }
    })
    .catch(error => {
        console.error('Error updating quantity:', error);
    });
}

function updateCartTotal(total) {
    const totalElement = document.querySelector('.cart-total');
    if (totalElement) {
        totalElement.textContent = `$${parseFloat(total).toFixed(2)}`;
    }
}

// Product Rating System
function initProductRating() {
    const ratingStars = document.querySelectorAll('.rating-stars .star');
    
    ratingStars.forEach((star, index) => {
        star.addEventListener('click', () => {
            const rating = index + 1;
            setRating(rating);
        });
        
        star.addEventListener('mouseenter', () => {
            highlightStars(index + 1);
        });
        
        star.addEventListener('mouseleave', () => {
            highlightStars(getCurrentRating());
        });
    });
}

function setRating(rating) {
    const stars = document.querySelectorAll('.rating-stars .star');
    const ratingInput = document.querySelector('input[name="rating"]');
    
    stars.forEach((star, index) => {
        if (index < rating) {
            star.classList.add('active');
        } else {
            star.classList.remove('active');
        }
    });
    
    if (ratingInput) {
        ratingInput.value = rating;
    }
}

function highlightStars(rating) {
    const stars = document.querySelectorAll('.rating-stars .star');
    
    stars.forEach((star, index) => {
        if (index < rating) {
            star.classList.add('active');
        } else {
            star.classList.remove('active');
        }
    });
}

function getCurrentRating() {
    const activeStars = document.querySelectorAll('.rating-stars .star.active');
    return activeStars.length;
}

// Utility Functions
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

function throttle(func, limit) {
    let inThrottle;
    return function() {
        const args = arguments;
        const context = this;
        if (!inThrottle) {
            func.apply(context, args);
            inThrottle = true;
            setTimeout(() => inThrottle = false, limit);
        }
    };
}

// Initialize rating system if present
document.addEventListener('DOMContentLoaded', function() {
    if (document.querySelector('.rating-stars')) {
        initProductRating();
    }
});

// Export functions for global use
window.ShopEase = {
    addToCart,
    toggleWishlist,
    showNotification,
    updateQuantity,
    setRating
};
