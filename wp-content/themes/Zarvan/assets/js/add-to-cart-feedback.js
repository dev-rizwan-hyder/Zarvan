/**
 * Add to Cart Button Feedback
 * Shows "Item Added to Cart" with checkmark when item is added
 */

document.addEventListener('DOMContentLoaded', function() {
    
    // Function to handle button feedback
    function handleAddToCartClick(button) {
        // Store original content
        const originalHTML = button.innerHTML;
        const originalText = button.innerText;
        
        console.log('Add to cart clicked on:', button);
        console.log('Original HTML:', originalHTML);
        
        // Update button appearance
        button.innerHTML = '<i class="fa-solid fa-check" style="margin-right: 6px;"></i> Item Added to Cart';
        button.classList.add('added-feedback');
        button.disabled = true;

        // Apply inline styles for immediate feedback
        button.style.backgroundColor = '#10b981';
        button.style.borderColor = '#10b981';
        button.style.color = 'white';

        console.log('Button updated to show success message');

        // Reset after 2 seconds
        setTimeout(() => {
            button.innerHTML = originalHTML;
            button.innerText = originalText;
            button.classList.remove('added-feedback');
            button.disabled = false;
            button.style.backgroundColor = '';
            button.style.borderColor = '';
            button.style.color = '';
            console.log('Button reset to original state');
        }, 2000);

        // Refresh cart sidebar after 1 second (while button is still showing success)
        setTimeout(() => {
            console.log('Refreshing cart sidebar');
            refreshCartSidebar();
        }, 1000);
    }

    // Handle custom add to cart buttons (homepage, listing pages)
    function handleCustomAddToCart(button) {
        const productId = button.dataset.productId;
        const quantity = parseInt(button.dataset.quantity) || 1;

        if (!productId) {
            console.error('Product ID not found on button');
            return;
        }

        if (typeof zarvanAjax === 'undefined') {
            console.error('zarvanAjax not available');
            return;
        }

        // Add product to cart via AJAX
        fetch(zarvanAjax.ajaxurl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'action=add_to_cart&nonce=' + zarvanAjax.nonce + '&product_id=' + productId + '&quantity=' + quantity
        })
        .then(response => response.json())
        .then(data => {
            if (data.success || data.cart_contents) {
                console.log('Product added to cart successfully');
                // Show success message
                handleAddToCartClick(button);
            } else {
                console.error('Failed to add to cart:', data);
                button.innerHTML = '<i class="fa-solid fa-exclamation-circle" style="margin-right: 6px;"></i> Error Adding Item';
                button.style.backgroundColor = '#ef4444';
                button.style.borderColor = '#ef4444';
                button.style.color = 'white';
                setTimeout(() => {
                    location.reload();
                }, 2000);
            }
        })
        .catch(error => {
            console.error('Error adding to cart:', error);
            button.innerHTML = '<i class="fa-solid fa-exclamation-circle" style="margin-right: 6px;"></i> Error Adding Item';
            button.style.backgroundColor = '#ef4444';
            button.style.borderColor = '#ef4444';
            button.style.color = 'white';
            setTimeout(() => {
                location.reload();
            }, 2000);
        });
    }

    // Handle single product form submission
    document.addEventListener('submit', function(e) {
        if (e.target.classList.contains('cart')) {
            const addBtn = e.target.querySelector('button[type="submit"]');
            if (addBtn && !addBtn.classList.contains('qty-decrease') && !addBtn.classList.contains('qty-increase')) {
                handleAddToCartClick(addBtn);
            }
        }
    }, true);

    // Handle AJAX add to cart buttons (all variants)
    const addToCartSelectors = [
        'a.add_to_cart_button',
        'button.add_to_cart_button',
        'a.ajax_add_to_cart',
        'button.ajax_add_to_cart',
        'a.single_add_to_cart_button',
        'button.single_add_to_cart_button',
        '#add-to-cart-single',
        'button.add-to-cart-single',
        'button.add-to-cart-btn'  // Homepage custom buttons
    ];

    // Function to attach listeners to buttons
    function attachListenersToButtons() {
        addToCartSelectors.forEach(selector => {
            document.querySelectorAll(selector).forEach(btn => {
                // Skip if already has listener
                if (btn.dataset.listenerAttached) return;
                
                btn.dataset.listenerAttached = 'true';
                
                // For custom add-to-cart-btn buttons (homepage)
                if (btn.classList.contains('add-to-cart-btn')) {
                    btn.addEventListener('click', function(e) {
                        e.preventDefault();
                        handleCustomAddToCart(this);
                    });
                } else {
                    // For WooCommerce standard buttons
                    btn.addEventListener('click', function(e) {
                        setTimeout(() => {
                            handleAddToCartClick(this);
                        }, 100);
                    });
                }
            });
        });
    }

    // Initial button handling
    attachListenersToButtons();

    // Handle WooCommerce added_to_cart event (AJAX)
    document.addEventListener('added_to_cart', function() {
        console.log('WooCommerce added_to_cart event triggered');
        // Reattach listeners to new buttons
        attachListenersToButtons();
    });

    // Handle dynamically added buttons (after AJAX)
    const observer = new MutationObserver(function(mutations) {
        let needsReattach = false;
        mutations.forEach(function(mutation) {
            if (mutation.addedNodes.length) {
                mutation.addedNodes.forEach(function(node) {
                    if (node.nodeType === 1) { // Element node
                        addToCartSelectors.forEach(selector => {
                            if (node.matches?.(selector) || node.querySelector?.(selector)) {
                                needsReattach = true;
                            }
                        });
                    }
                });
            }
        });
        
        if (needsReattach) {
            console.log('New cart buttons detected, reattaching listeners');
            setTimeout(() => {
                attachListenersToButtons();
            }, 500);
        }
    });

    // Start observing the document for changes
    observer.observe(document.body, {
        childList: true,
        subtree: true
    });

    // Function to refresh cart sidebar content
    function refreshCartSidebar() {
        if (typeof zarvanAjax === 'undefined') {
            console.log('zarvanAjax not available, skipping sidebar refresh');
            return;
        }

        fetch(zarvanAjax.ajaxurl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'action=zarvan_refresh_cart_items&nonce=' + zarvanAjax.nonce
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Update cart count
                const cartBadge = document.getElementById('cart-count-badge');
                if (cartBadge && data.data.cart_count) {
                    cartBadge.textContent = data.data.cart_count;
                }
                
                // Update cart items container
                const itemsContainer = document.getElementById('cart-sidebar-content');
                if (itemsContainer && data.data.items_html) {
                    itemsContainer.innerHTML = data.data.items_html;
                    console.log('Cart items updated');
                    
                    // Reattach event listeners to new items
                    attachCartSidebarListeners();
                }
                
                // Update totals
                const subtotal = document.getElementById('cart-sidebar-subtotal');
                if (subtotal && data.data.subtotal) {
                    subtotal.innerHTML = data.data.subtotal;
                }
                
                const total = document.getElementById('cart-sidebar-total');
                if (total && data.data.total) {
                    total.innerHTML = data.data.total;
                }
                
                // Open the sidebar automatically
                const sidebar = document.getElementById('cart-sidebar');
                const overlay = document.getElementById('cart-sidebar-overlay');
                if (sidebar && overlay) {
                    sidebar.classList.remove('translate-x-full');
                    overlay.classList.remove('hidden');
                    document.body.style.overflow = 'hidden';
                }
            }
        })
        .catch(error => {
            console.error('Error refreshing cart sidebar:', error);
        });
    }

    // Function to reattach listeners to cart sidebar buttons
    function attachCartSidebarListeners() {
        // Quantity increase/decrease
        document.querySelectorAll('.cart-sidebar .qty-increase, #cart-sidebar .qty-increase').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                const cartItemKey = this.dataset.cartItemKey;
                const currentQtyEl = this.parentElement.querySelector('.qty-display');
                if (currentQtyEl) {
                    const currentQty = parseInt(currentQtyEl.textContent) || 0;
                    updateCartItem(cartItemKey, currentQty + 1);
                }
            });
        });

        document.querySelectorAll('.cart-sidebar .qty-decrease, #cart-sidebar .qty-decrease').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                const cartItemKey = this.dataset.cartItemKey;
                const currentQtyEl = this.parentElement.querySelector('.qty-display');
                if (currentQtyEl) {
                    const currentQty = parseInt(currentQtyEl.textContent) || 1;
                    if (currentQty > 1) {
                        updateCartItem(cartItemKey, currentQty - 1);
                    }
                }
            });
        });

        // Remove button
        document.querySelectorAll('.cart-sidebar .remove-item, #cart-sidebar .remove-item').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                const cartItemKey = this.dataset.cartItemKey;
                removeCartItem(cartItemKey);
            });
        });
    }

    // Helper functions for cart updates
    function updateCartItem(cartItemKey, newQty) {
        if (!cartItemKey || newQty < 1 || typeof zarvanAjax === 'undefined') return;

        fetch(zarvanAjax.ajaxurl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'action=zarvan_update_cart_item&cart_item_key=' + encodeURIComponent(cartItemKey) + '&quantity=' + newQty + '&nonce=' + zarvanAjax.nonce
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                refreshCartSidebar();
                const cartBadge = document.getElementById('cart-count-badge');
                if (cartBadge && data.data.cart_count) {
                    cartBadge.textContent = data.data.cart_count;
                }
            }
        })
        .catch(error => console.error('Error updating cart:', error));
    }

    function removeCartItem(cartItemKey) {
        if (!cartItemKey || typeof zarvanAjax === 'undefined') return;

        fetch(zarvanAjax.ajaxurl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'action=zarvan_remove_cart_item&cart_item_key=' + encodeURIComponent(cartItemKey) + '&nonce=' + zarvanAjax.nonce
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                refreshCartSidebar();
                const cartBadge = document.getElementById('cart-count-badge');
                if (cartBadge && data.data.cart_count) {
                    cartBadge.textContent = data.data.cart_count;
                }
            }
        })
        .catch(error => console.error('Error removing from cart:', error));
    }
});
